from http.client import REQUEST_TIMEOUT
from rest_framework import status
from rest_framework.decorators import api_view, parser_classes, permission_classes
from rest_framework.response import Response
from rest_framework.parsers import MultiPartParser, FormParser
from django.core.files.storage import default_storage
from django.core.files.base import ContentFile
from django.shortcuts import render
from django.conf import settings
import logging
from django.views.decorators.csrf import csrf_exempt
import os
import random
import requests
from openai import OpenAI

from .models import PredictionHistory, ChatSession, ChatConsult
from rest_framework.permissions import AllowAny
from .serializers import (
    PredictionHistorySerializer,
    PredictionResponseSerializer,
    ChatStartSerializer,
    ChatStartResponseSerializer,
    ChatAnswerSerializer,
    ChatResultSerializer,
    ConsultStartSerializer,
    ConsultMessageSerializer,
    ConsultResponseSerializer,
)
from .ai_model import get_ai_model, YoloSkinSegment
from .constrants import PromptLLM
logger = logging.getLogger('derma_api')
if not logger.handlers:
    try:
        log_file_path = os.path.join(settings.BASE_DIR, 'derma_api.log')
        file_handler = logging.FileHandler(log_file_path)
        formatter = logging.Formatter('%(asctime)s [%(levelname)s] %(name)s - %(message)s')
        file_handler.setFormatter(formatter)
        logger.addHandler(file_handler)
        logger.setLevel(logging.INFO)
    except Exception as _e:
        # Fallback to default logger if file handler setup fails
        logger.addHandler(logging.StreamHandler())
        logger.setLevel(logging.INFO)


def home_view(request):
    """
    View để hiển thị trang chủ với form upload ảnh
    """
    return render(request, 'home.html')


# Helper utilities
def _normalize_intent(raw: str, summary: str, user_msg: str) -> str:
    """Normalize intent LLM output to either 'disease' or 'other'.
    If raw contains disease keywords or the summary/user message mentions disease names,
    return 'disease'. Otherwise return 'other'.
    """
    if not raw:
        raw = ''
    r = raw.strip().lower()
    # explicit direct matches
    if r == 'disease' or 'disease' in r:
        return 'disease'
    if r == 'other' or 'other' in r:
        return 'other'

    # fallback: check for disease names in raw, summary or user_msg
    text = ' '.join([raw, summary or '', user_msg or '']).lower()
    alias_map = {
        'lupus': 'Lupus', 'nấm da': 'Nấm da', 'nam da': 'Nấm da', 'ghẻ': 'Ghẻ', 'ghe': 'Ghẻ',
        'mè đay': 'Mè đay', 'mề đay': 'Mè đay', 'me day': 'Mè đay', 'mày đay': 'Mè đay',
        'zona': 'Zona', 'hiv': 'Hiv', 'vảy nến': 'Vảy nến', 'vay nen': 'Vảy nến'
    }
    for alias in alias_map.keys():
        if alias in text:
            return 'disease'

    # default to other
    return 'other'


def _extract_disease(raw: str) -> str:
    """Extract canonical disease name from LLM's detect_disease output.
    If none matched, return raw stripped.
    """
    if not raw:
        return ''
    t = raw.strip()
    low = t.lower()
    # immediate 'Không xác định' handling
    if 'không xác định' in low or 'khong xac dinh' in low:
        return 'Không xác định'

    import re
    # 1) explicit disease name matching with word boundaries
    mapping = {
        'lupus': 'Lupus',
        'nấm da': 'Nấm da', 'nam da': 'Nấm da',
        'ghẻ': 'Ghẻ', 'ghe': 'Ghẻ',
        'mè đay': 'Mè đay', 'mề đay': 'Mè đay', 'me day': 'Mè đay', 'mày đay': 'Mè đay',
        'zona': 'Zona', 'zona thần kinh': 'Zona',
        'hiv': 'Hiv', 'hiv/aids': 'Hiv',
        'vảy nến': 'Vảy nến', 'vay nen': 'Vảy nến'
    }
    for alias, canon in mapping.items():
        pattern = r"\b" + re.escape(alias) + r"\b"
        if re.search(pattern, low, flags=re.IGNORECASE):
            return canon

    # 2) symptom-keyword heuristic scoring
    symptom_map = {
        'Mè đay': ['ngứa', 'sẩn phù', 'mảng đỏ', 'phù', 'mẩn', 'ngứa kèm'],
        'Ghẻ': ['đường hầm', 'ngứa về đêm', 'kẽ ngón tay', 'mụn nước li ti'],
        'Vảy nến': ['vảy trắng', 'vảy', 'mảng đỏ dày', 'mảng đỏ', 'bạc', 'thick', 'dày lên'],
        'Lupus': ['cánh bướm', 'nhạy cảm ánh nắng', 'ban đỏ hình cánh bướm', 'đau khớp'],
        'Zona': ['theo dải', 'mụn nước theo dải', 'một bên cơ thể', 'đau rát trước'],
        'Nấm da': ['viền rõ', 'hình tròn', 'lan dần', 'nấm'],
        'Hiv': ['quan hệ không an toàn', 'sùi', 'loét', 'sụt cân']
    }
    scores = {k: 0 for k in symptom_map.keys()}
    for disease, keywords in symptom_map.items():
        for kw in keywords:
            if kw in low:
                scores[disease] += 1

    best = None
    best_score = 0
    for d, s in scores.items():
        if s > best_score:
            best = d
            best_score = s

    if best_score > 0 and best:
        return best

    # 3) try regex for canonical names (fallback)
    m = re.search(r"(Lupus|Nấm da|Ghẻ|Mè đay|Zona|Hiv|Vảy nến)", t, re.IGNORECASE)
    if m:
        return _disease_display_name(m.group(1))

    return t


def _parse_detect_disease_output(raw: str) -> dict:
    """Parse the 3-line DETECT_DISEASE output into dict {top, matched, others}.
    Be tolerant to extra text and casing. matched/others are lists (may be empty).
    """
    ret = {'top': '', 'matched': [], 'others': []}
    if not raw:
        return ret
    lines = [l.strip() for l in raw.splitlines() if l.strip()]
    # Try to find lines starting with Top:, Matched:, Others:
    for ln in lines:
        low = ln.lower()
        if low.startswith('top:'):
            ret['top'] = ln.split(':', 1)[1].strip()
        elif low.startswith('matched:'):
            val = ln.split(':', 1)[1].strip()
            if val and val.lower() not in ('none', 'n/a'):
                ret['matched'] = [s.strip() for s in val.split(',') if s.strip()]
        elif low.startswith('others:'):
            val = ln.split(':', 1)[1].strip()
            if val and val.lower() not in ('none', 'n/a'):
                ret['others'] = [s.strip() for s in val.split(',') if s.strip()]

    # Fallback: if top is empty, try first token of raw via _extract_disease
    if not ret['top']:
        candidate = _extract_disease(raw)
        ret['top'] = candidate

    return ret


def _score_candidates(summary: str, symptoms_map: dict, top_n: int = 3) -> list:
    """Score diseases by presence of symptom keywords in the summary.
    Returns a list of dicts: [{'disease': name, 'matches': [kw,...], 'score': n}, ...] sorted desc.
    """
    if not summary:
        return []
    low = summary.lower()
    results = []
    for d, keywords in symptoms_map.items():
        matches = []
        for kw in keywords:
            if kw.lower() in low:
                matches.append(kw)
        if matches:
            results.append({'disease': d, 'matches': matches, 'score': len(matches)})

    results.sort(key=lambda x: x['score'], reverse=True)
    return results[:top_n]


def call_llm2(user_question: str, system_prompt: str, model: str = "llama-3.1-8B") -> str:
    """Legacy LLM call using OpenAI-compatible endpoint (kept for fallback)."""
    api_key = os.environ.get('API_KEY')
    base_url = os.environ.get('VLLM_1')
    if not (api_key and base_url):
        logger.error(f"LLM backend not configured. api_key_present={bool(api_key)} base_url={base_url}")
        raise RuntimeError('LLM backend not configured')

    client = OpenAI(api_key=api_key, base_url=base_url)
    try:
        logger.info(f"LLM2 request start model={model} user_q_len={len(user_question or '')} sys_prompt_len={len(system_prompt or '')}")
        stream = client.chat.completions.create(
            model=model,
            messages=[
                {"role": "system", "content": system_prompt},
                {"role": "user", "content": user_question},
            ],
            stream=True,
            temperature=0.0,
        )
        response_text = ""
        for chunk in stream:
            try:
                delta = chunk.choices[0].delta
                content = getattr(delta, 'content', None)
                if content:
                    response_text += content
            except Exception:
                # ignore malformed chunks
                pass
        logger.info(f"LLM2 request done chars={len(response_text)}")
        return response_text
    except Exception as e:
        logger.exception(f"LLM2 request failed: {e}")
        return f"LLM error: {e}"


def call_llm(user_question: str, system_prompt: str, model: str = "gemini-2.0-flash", temperature: float = 0.0) -> str:
    """Call configured LLM backend.

    Behavior:
    - If `LLM_API_URL` is set in env, call that (expected qqwen-compatible HTTP API)
      using `LLM_MODEL_NAME` (or `model` arg as fallback) and `LLM_API_KEY` for Bearer auth.
    - Otherwise fall back to the original Google Gemini HTTP API using `GEMINI_API_KEY`.
    """
    # Prefer generic LLM endpoint configured via env (e.g. qqwen)
    llm_base = os.environ.get('LLM_API_URL')
    llm_model = os.environ.get('LLM_MODEL_NAME') or model
    llm_key = os.environ.get('LLM_API_KEY')

    # Combine system and user into messages structure
    if system_prompt:
        messages = [
            {"role": "system", "content": system_prompt},
            {"role": "user", "content": user_question},
        ]
    else:
        messages = [{"role": "user", "content": user_question}]

    # If a generic LLM endpoint is configured, call it (qqwen-compatible)
    if llm_base:
        # Ensure base URL ends with slash handling
        base = llm_base.rstrip('/') + '/'
        url = base + 'v1/chat/completions'
        headers = {
            'Content-Type': 'application/json',
        }
        if llm_key:
            headers['Authorization'] = f'Bearer {llm_key}'

        payload = {
            'model': llm_model,
            'messages': messages,
            'temperature': float(temperature),
            'max_tokens': 1024,
        }

        try:
            logger.info(f"LLM request start (generic) model={llm_model} prompt_len={sum(len(m.get('content','')) for m in messages)}")
            resp = requests.post(url, headers=headers, json=payload, timeout=30)
            resp.raise_for_status()
            data = resp.json()
            # Expected response shape similar to OpenAI: choices[0].message.content or choices[0].delta
            choices = data.get('choices') or []
            if not choices:
                logger.warning(f"LLM generic empty choices: {data}")
                return "LLM error: empty response"

            # Try assembling text from choices
            parts = []
            # Newer APIs may provide message/content
            first = choices[0]
            # If streaming-like chunks
            if 'message' in first and isinstance(first['message'], dict):
                content = first['message'].get('content')
                if isinstance(content, str):
                    parts.append(content)
                elif isinstance(content, dict):
                    # sometimes content is { 'parts': [...] }
                    for p in content.get('parts', []):
                        if isinstance(p, str):
                            parts.append(p)
                        elif isinstance(p, dict) and 'text' in p:
                            parts.append(p.get('text'))
            elif 'delta' in first:
                # streaming style
                delta = first.get('delta', {})
                txt = delta.get('content') or delta.get('text')
                if txt:
                    parts.append(txt)
            else:
                # fallback: try choices[0].text
                txt = first.get('text')
                if txt:
                    parts.append(txt)

            result = "".join([p for p in parts if p]).strip()
            logger.info(f"LLM request done chars={len(result)}")
            return result or "LLM error: empty text"
        except Exception as e:
            logger.exception(f"LLM generic request failed: {e}")
            return f"LLM error: {e}"

    # Fallback to Gemini if configured
    api_key = os.environ.get('GEMINI_API_KEY')
    if not api_key:
        logger.error("No LLM backend configured (neither LLM_API_URL nor GEMINI_API_KEY present)")
        raise RuntimeError('LLM backend not configured')

    url = f"https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent"
    headers = {
        'Content-Type': 'application/json',
        'X-Goog-Api-Key': api_key,
    }
    # Combine system and user into one content while keeping system context first
    prompt_text = f"{system_prompt}\n\nNgười dùng: {user_question}" if system_prompt else user_question
    payload = {
        "contents": [
            {
                "parts": [
                    {"text": prompt_text}
                ]
            }
        ]
    }
    try:
        logger.info(f"Gemini request start model={model} prompt_len={len(prompt_text)}")
        resp = requests.post(url, headers=headers, json=payload, timeout=20)
        resp.raise_for_status()
        data = resp.json()
        # Parse Gemini response: candidates[0].content.parts[*].text
        candidates = data.get('candidates') or []
        if not candidates:
            logger.warning(f"Gemini empty candidates: {data}")
            return "LLM error: empty response"
        parts = (candidates[0].get('content') or {}).get('parts') or []
        texts = []
        for p in parts:
            t = p.get('text')
            if t:
                texts.append(t)
        result = "".join(texts).strip()
        logger.info(f"Gemini request done chars={len(result)}")
        return result or "LLM error: empty text"
    except Exception as e:
        logger.exception(f"Gemini request failed: {e}")
        return f"LLM error: {e}"

@api_view(['POST'])
@parser_classes([MultiPartParser, FormParser])
@permission_classes([AllowAny])
@csrf_exempt
def predict_disease(request):
    """
    API endpoint để dự đoán bệnh da từ ảnh upload
    """
    if 'image' not in request.FILES:
        return Response(
            {'error': 'Không tìm thấy file ảnh'}, 
            status=status.HTTP_400_BAD_REQUEST
        )
    
    image_file = request.FILES['image']
    
    # Kiểm tra định dạng file
    allowed_extensions = ['.jpg', '.jpeg', '.png', '.bmp', '.tiff']
    file_extension = os.path.splitext(image_file.name)[1].lower()
    
    if file_extension not in allowed_extensions:
        return Response(
            {'error': 'Định dạng file không được hỗ trợ. Vui lòng upload file JPG, PNG, BMP hoặc TIFF'},
            status=status.HTTP_400_BAD_REQUEST
        )
    
    try:
       
        temp_path = default_storage.save(f'temp/{image_file.name}', ContentFile(image_file.read()))
        temp_file_path = default_storage.path(temp_path)

      
        yolo_skin = YoloSkinSegment()
        is_skin = yolo_skin.is_skin(temp_file_path)
        if not is_skin:
            
            if os.path.exists(temp_file_path):
                os.remove(temp_file_path)
            return Response({
                'prediction_1': 'Không xác định',
                'confidence_1': 0.0,
                'prediction_2': 'Không xác định',
                'confidence_2': 0.0,
                'message': 'Ảnh không phải là vùng da, vui lòng thử lại với ảnh khác.'
            }, status=status.HTTP_200_OK)
        

        # Dự đoán
        ai_model = get_ai_model()
        prediction_result = ai_model.predict(temp_file_path)
        
        # Lưu vào database
        prediction_history = PredictionHistory.objects.create(
            image=image_file,
            prediction_1=prediction_result['prediction_1'],
            confidence_1=prediction_result['confidence_1'],
            prediction_2=prediction_result['prediction_2'],
            confidence_2=prediction_result['confidence_2']
        )
        
        # Xóa file tạm
        if os.path.exists(temp_file_path):
            os.remove(temp_file_path)
        
        # Trả về kết quả kèm prediction_id để client khởi tạo chat
        payload = dict(prediction_result)
        payload['prediction_id'] = prediction_history.id
        serializer = PredictionResponseSerializer(payload)
        return Response(serializer.data, status=status.HTTP_200_OK)
        
    except Exception as e:
        return Response(
            {'error': f'Lỗi xử lý: {str(e)}'}, 
            status=status.HTTP_500_INTERNAL_SERVER_ERROR
        )


@api_view(['GET'])
@permission_classes([AllowAny])
@csrf_exempt
def get_prediction_history(request):
    """
    API endpoint để lấy lịch sử dự đoán
    """
    try:
        predictions = PredictionHistory.objects.all()[:10]  # Lấy 10 dự đoán gần nhất
        serializer = PredictionHistorySerializer(predictions, many=True)
        return Response(serializer.data, status=status.HTTP_200_OK)
    except Exception as e:
        return Response(
            {'error': f'Lỗi: {str(e)}'}, 
            status=status.HTTP_500_INTERNAL_SERVER_ERROR
        )


@api_view(['GET'])
@permission_classes([AllowAny])
@csrf_exempt
def health_check(request):
    """
    API endpoint để kiểm tra trạng thái hệ thống
    """
    try:
        ai_model = get_ai_model()
        return Response({
            'status': 'healthy',
            'model_loaded': ai_model is not None,
            'device': str(ai_model.device) if ai_model else 'N/A'
        }, status=status.HTTP_200_OK)
    except Exception as e:
        return Response({
            'status': 'unhealthy',
            'error': str(e)
        }, status=status.HTTP_500_INTERNAL_SERVER_ERROR)


# ---------------- Chatbot triage ---------------- #

QUESTION_BANK = {
    'Lupus': [
        'Trên mặt bạn có xuất hiện ban đỏ hình cánh bướm qua sống mũi không?',
        'Khi ra nắng, vùng da bị ban đỏ có đỏ rực hoặc đau rát hơn không?',
        'Bạn có kèm theo mệt mỏi, đau khớp hoặc rụng tóc không?',
    ],
    'Nấm da': [
        'Tổn thương da có hình tròn/ viền rõ (tổn thương dạng đồng xu) lan dần ra ngoài và lành ở giữa không?',
        'Bạn có cảm giác ngứa nhiều hơn khi ra mồ hôi hoặc thời tiết nóng không?',
        'Có ai trong gia đình hoặc người tiếp xúc gần bạn cũng bị như vậy không?',
    ],
    'Ghẻ': [
        'Bạn có ngứa dữ dội về đêm, đặc biệt ở kẽ ngón tay, cổ tay, vùng bụng hoặc bẹn không?',
        'Có xuất hiện các đường hầm nhỏ ngoằn ngoèo hoặc mụn nước li ti không?',
        'Có người thân bị ngứa tương tự không?',
    ],
    'Mè đay': [
        'Các mảng đỏ hoặc sẩn phù có xuất hiện nhanh rồi biến mất trong vòng vài giờ không?',
        'Ngứa có kèm theo nóng rát hoặc châm chích không?',
        'Bạn có tiếp xúc với thức ăn, thuốc hoặc yếu tố lạ (bụi, lông thú, côn trùng) trước khi xuất hiện mẩn không?',
    ],
    'Zona': [
        'Bạn có cảm giác đau rát hoặc tê buốt ở một bên cơ thể trước khi nổi mụn không?',
        'Các mụn nước có mọc thành từng dải, tập trung một bên cơ thể không?',
        'Bạn có từng bị thuỷ đậu chưa?',
    ],
    'Hiv': [
        'Bạn có từng quan hệ tình dục không an toàn hoặc dùng chung kim tiêm không?',
        'Bạn có nổi mụn cóc, sùi hoặc loét ở vùng hậu môn/ sinh dục không?',
        'Bạn có bị sụt cân, sốt nhẹ kéo dài không?',
    ],
    'Vảy nến': [
        'Tổn thương trên da của bạn có xuất hiện những mảng đỏ phủ vảy trắng bạc không?',
        'Những mảng này có thường xuất hiện ở khuỷu tay, đầu gối, móng tay, móng chân hoặc da đầu và kéo dài nhiều tuần đến nhiều tháng không?',
        'Bạn có cảm giác ngứa, rát nhẹ hoặc đau ở vùng da tổn thương kèm theo nứt nẻ, chảy máu khi cạo vảy không?'
    ]
}


def _disease_display_name(name: str) -> str:
    mapping = {
        'BinhThuong': 'Bình thường',
        'binhthuong': 'Bình thường',
        'Lupus': 'Lupus',
        'Nấm da': 'Nấm da',
        'Nam da': 'Nấm da',
        'Ghẻ': 'Ghẻ',
        'Ghe': 'Ghẻ',
        'Mày đay': 'Mè đay',
        'Mè đay': 'Mè đay',
        'Me day': 'Mè đay',
        'Zona thần kinh': 'Zona',
        'Zona': 'Zona',
        'HIV': 'Hiv',
        'Hiv': 'Hiv',
        'HPV': 'Hiv',
        'Vay nen': 'Vảy nến',
    }
    return mapping.get(name, name)


@api_view(['POST'])
@permission_classes([AllowAny])
@csrf_exempt
def chat_start(request):
    serializer = ChatStartSerializer(data=request.data)
    if not serializer.is_valid():
        return Response(serializer.errors, status=status.HTTP_400_BAD_REQUEST)

    prediction_id = serializer.validated_data['prediction_id']
    try:
        pred = PredictionHistory.objects.get(id=prediction_id)
    except PredictionHistory.DoesNotExist:
        return Response({'error': 'prediction not found'}, status=status.HTTP_404_NOT_FOUND)

    diseases_raw = [pred.prediction_1, pred.prediction_2]

    # Nếu nhãn đầu tiên là "binhthuong" (không phân biệt hoa thường) thì bỏ qua hỏi đáp và trả về ngay
    first_label = (pred.prediction_1 or '').strip()
    if first_label.lower() == 'binhthuong':
        diseases = ['Bình thường']
        base_conf = [1.0]
        session = ChatSession.objects.create(
            prediction=pred,
            diseases=diseases,
            base_confidences=base_conf,
            questions=[],
            answers=[],
            completed=True,
        )
        resp = ChatStartResponseSerializer({'session_id': session.id, 'diseases': diseases, 'questions': [], 'base_confidences': base_conf})
        return Response(resp.data, status=status.HTTP_200_OK)

    # Nếu độ tự tin top-1 < 0.4 thì không hỏi câu hỏi, trả về "Chưa xác định"
    top_conf = float(pred.confidence_1) / 100.0 if pred.confidence_1 is not None else 0.0
    if top_conf < 0.4:
        diseases = ['Chưa xác định']
        base_conf = [1.0]
        session = ChatSession.objects.create(
            prediction=pred,
            diseases=diseases,
            base_confidences=base_conf,
            questions=[],
            answers=[],
            completed=True,
        )
        resp = ChatStartResponseSerializer({'session_id': session.id, 'diseases': diseases, 'questions': [], 'base_confidences': base_conf})
        return Response(resp.data, status=status.HTTP_200_OK)

    base_conf = [float(pred.confidence_1)/100.0, float(pred.confidence_2)/100.0]

    diseases = []
    for d in diseases_raw:
        diseases.append(_disease_display_name(d))

    questions = []
    qid = 1
    for d in diseases:
        bank = QUESTION_BANK.get(d, [])
        sampled = random.sample(bank, k=min(4, len(bank))) if bank else []
        for q in sampled:
            questions.append({'id': qid, 'disease': d, 'text': q})
            qid += 1

    session = ChatSession.objects.create(
        prediction=pred,
        diseases=diseases,
        base_confidences=base_conf,
        questions=questions,
        answers=[],
        completed=False,
    )

    resp = ChatStartResponseSerializer({'session_id': session.id, 'diseases': diseases, 'questions': questions, 'base_confidences': base_conf})
    return Response(resp.data, status=status.HTTP_200_OK)


@api_view(['POST'])
@permission_classes([AllowAny])
@csrf_exempt
def chat_answer(request):
    serializer = ChatAnswerSerializer(data=request.data)
    if not serializer.is_valid():
        return Response(serializer.errors, status=status.HTTP_400_BAD_REQUEST)

    session_id = serializer.validated_data['session_id']
    answers = serializer.validated_data['answers']

    try:
        session = ChatSession.objects.get(id=session_id)
    except ChatSession.DoesNotExist:
        return Response({'error': 'session not found'}, status=status.HTTP_404_NOT_FOUND)

    qs = session.questions
    if len(answers) != len(qs):
        return Response({'error': 'answers length mismatch'}, status=status.HTTP_400_BAD_REQUEST)

    diseases = session.diseases
    probs = {d: c for d, c in zip(diseases, session.base_confidences)}
    
    # Đếm số câu hỏi cho mỗi bệnh
    disease_question_counts = {}
    for q in qs:
        d = q['disease']
        disease_question_counts[d] = disease_question_counts.get(d, 0) + 1
    logger.info(f"[chat_answer] diseases={diseases} base_confidences={session.base_confidences} disease_question_counts={disease_question_counts}")

    # Đếm số câu trả lời 'yes' cho mỗi bệnh
    disease_yes_counts = {d: 0 for d in diseases}
    for i, ans in enumerate(answers):
        q = qs[i]
        d = q['disease']
        if ans == 'yes':
            disease_yes_counts[d] += 1
    logger.info(f"[chat_answer] disease_yes_counts={disease_yes_counts}")

    max_yes = max(disease_yes_counts.values())
    top_yes_diseases = [d for d in diseases if disease_yes_counts[d] == max_yes]
    logger.info(f"[chat_answer] top_yes_diseases={top_yes_diseases} max_yes={max_yes}")

    if len(top_yes_diseases) == 1:
        # Nếu chỉ có 1 bệnh có nhiều câu trả lời 'yes' nhất, chọn luôn bệnh đó
        top_diagnosis = top_yes_diseases[0]
        logger.info(f"[chat_answer] top_diagnosis (by yes count)={top_diagnosis}")
    else:
        # Nếu hòa, mới xét xác suất như cũ
        for i, ans in enumerate(answers):
            q = qs[i]
            d = q['disease']
            if ans == 'yes':
                probs[d] *= 1.35
            else:
                probs[d] *= 0.85
        logger.info(f"[chat_answer] adjusted_probs={probs} answers={answers}")
        # Logic cũ: ưu tiên bệnh có nhiều câu hỏi hơn
        max_questions = max(disease_question_counts.values())
        top_diseases = [d for d in diseases if disease_question_counts.get(d, 0) == max_questions]
        logger.info(f"[chat_answer] top_diseases_by_questions={top_diseases} max_questions={max_questions}")
        if len(top_diseases) == 1:
            top_diagnosis = top_diseases[0]
        else:
            top_diagnosis = max(top_diseases, key=lambda d: probs.get(d, 0))
        logger.info(f"[chat_answer] top_diagnosis (by prob)={top_diagnosis}")

    # Normalize probabilities
    total = sum(probs.values()) or 1.0
    probs = {k: v/total for k, v in probs.items()}

    session.answers = [{'id': qs[i]['id'], 'answer': answers[i]} for i in range(len(qs))]
    session.completed = True
    session.final_probabilities = probs
    session.save()

    resp = {'completed': True, 'final_probabilities': probs, 'top_diagnosis': top_diagnosis}


    return Response(ChatResultSerializer(resp).data, status=status.HTTP_200_OK)


@api_view(['POST'])
@permission_classes([AllowAny])
@csrf_exempt
def consult_start(request):
    """Start a 1:1 consultation chat with the diagnosis context and symptom list."""
    serializer = ConsultStartSerializer(data=request.data)
    if not serializer.is_valid():
        return Response(serializer.errors, status=status.HTTP_400_BAD_REQUEST)

    data = serializer.validated_data
    prediction = None
    triage = None
    if data.get('prediction_id'):
        prediction = PredictionHistory.objects.filter(id=data['prediction_id']).first()
    if data.get('triage_session_id'):
        triage = ChatSession.objects.filter(id=data['triage_session_id']).first()

    top_dx = data.get('top_diagnosis')
    probs = data.get('final_probabilities', {})
    if not top_dx and triage:
        # derive from triage result if available
        if triage.final_probabilities:
            top_dx = max(triage.final_probabilities, key=triage.final_probabilities.get)
            probs = triage.final_probabilities

  
    SYMPTOMS = {
        'Lupus': [
            'Ban đỏ hình cánh bướm qua sống mũi',
            'Nhạy cảm ánh nắng',
            'Mệt mỏi, đau khớp, rụng tóc'
        ],
        'Nấm da': [
            'Tổn thương hình tròn, viền rõ, lành ở giữa',
            'Ngứa tăng khi ra mồ hôi hoặc nóng',
            'Có thể lây trong gia đình/tiếp xúc gần'
        ],
        'Ghẻ': [
            'Ngứa dữ dội về đêm',
            'Đường hầm nhỏ ngoằn ngoèo, mụn nước li ti',
            'Lây cho người thân'
        ],
        'Mè đay': [
            'Mảng đỏ/sẩn phù xuất hiện nhanh rồi tự hết vài giờ',
            'Ngứa kèm nóng rát/châm chích',
            'Liên quan thức ăn/thuốc/yếu tố lạ'
        ],
        'Zona': [
            'Đau rát hoặc tê buốt trước khi nổi mụn',
            'Mụn nước theo dải một bên cơ thể',
            'Tiền sử thủy đậu'
        ],
        'Hiv': [
            'Quan hệ không an toàn/dùng chung kim tiêm',
            'Tổn thương vùng sinh dục/hậu môn',
            'Sụt cân/sốt nhẹ kéo dài'
        ],
        'Vảy nến': [
            'Mảng đỏ phủ vảy trắng bạc',
            'Xuất hiện ở khuỷu tay, đầu gối, móng tay, móng chân hoặc da đầu',
            'Ngứa, rát nhẹ hoặc đau ở vùng da tổn thương kèm theo nứt nẻ, chảy máu khi cạo vảy'
        ]
    }

    if not top_dx:
        top_dx = 'Chưa xác định'
    symptoms = SYMPTOMS.get(top_dx, []) if top_dx else []

    # Build system prompt
    system_prompt = (
        "Bạn là trợ lý tư vấn y khoa da liễu. Hãy trả lời ngắn gọn, dễ hiểu, và khuyến cáo đi khám khi cần. "
        f"Chẩn đoán gợi ý: {top_dx}. Xác suất: {probs}. "
        f"Triệu chứng đặc trưng của {top_dx}: {', '.join(symptoms)}. "
        "Nếu người dùng hỏi về điều trị, nhắc họ tư vấn bác sĩ và đưa ra khuyến cáo chung (giữ vệ sinh, tránh gãi, ...)."
    )

    consult = ChatConsult.objects.create(
        prediction=prediction,
        triage_session=triage,
        top_diagnosis=top_dx,
        symptoms=symptoms,
        messages=[{'role': 'system', 'content': system_prompt}],
    )

    return Response({'session_id': consult.id}, status=status.HTTP_200_OK)
@api_view(['POST'])
@permission_classes([AllowAny])
@csrf_exempt
def consult_message(request):
    """Send a user message to consultation chatbot and return the assistant reply via VLLM proxy."""
    serializer = ConsultMessageSerializer(data=request.data)
    if not serializer.is_valid():
        logger.warning(f"consult_message invalid payload errors={serializer.errors}")
        return Response(serializer.errors, status=status.HTTP_400_BAD_REQUEST)

    session_id = serializer.validated_data['session_id']
    user_msg = serializer.validated_data['message']
    logger.info(f"=========Start Conversation=====")
    consult = ChatConsult.objects.filter(id=session_id).first()
    if not consult:
        logger.warning(f"consult_message session not found session_id={session_id}")
        return Response({'error': 'consult session not found'}, status=status.HTTP_404_NOT_FOUND)

    # Note: short chit-chat / gratitude handling moved to LLM intent prompt. Do not short-circuit here.

    # Lấy memory (lịch sử hội thoại)
    memory = ''
    for m in consult.messages:
        if m['role'] == 'user':
            memory += f"Người dùng: {m['content']}\n"
        

    # Heuristic: nếu người dùng trực tiếp nêu tên bệnh (ví dụ: 'mề đay', 'mè đay', 'mày đay', 'me day'),
    # thì đánh dấu intent là disease và seed detected_disease ngay để chatbot không phải hỏi lại.
    detected_disease = None
    lm = (user_msg or '').lower()
    disease_aliases = {
        'mè đay': 'Mè đay', 'mề đay': 'Mè đay', 'me day': 'Mè đay', 'may day': 'Mè đay', 'mày đay': 'Mè đay'
    }
    for alias, canon in disease_aliases.items():
        if alias in lm:
            logger.info(f"Heuristic detected disease alias in user message: {alias} -> {canon}")
            detected_disease = canon
            # we will set intent='disease' later after detection stage uses this seed
            break

    # 1. Tóm tắt câu hỏi (tóm tắt ngắn từ memory + câu hỏi mới)
    logger.info(f"Memory: {memory}")
    summarize_prompt = PromptLLM.SUMMARIZE_QUESTION.format(memory=memory, question=user_msg)
    summary = call_llm(user_msg, summarize_prompt)
    summary = summary.strip()
    # If memory exists, prepend a one-line summary from memory to help context
    if memory:
        summary = f"Tóm tắt lịch sử: {memory.splitlines()[-1] if memory.splitlines() else ''}. Câu hỏi: {summary}"
    logger.info(f"Summary: {summary}")


    # 2. Phân tích intent
    intent_prompt = PromptLLM.DETECT_INTENT.format(question=user_msg, summary=summary)
    raw_intent = call_llm(summary, intent_prompt)
    intent = _normalize_intent(raw_intent, summary, user_msg)
    logger.info(f"Intent raw: {raw_intent} -> normalized: {intent}")

    # Ensure these variables exist on all code paths to avoid UnboundLocalError
    matched_symptoms = []
    candidate_list = []
    normalized = ''

    if intent != 'disease':
        lm = (user_msg or '').lower()
        # Also check summary and explicit disease mentions
        summary_lc = (summary or '').lower()
        # map of aliases to canonical disease names
        alias_map = {
            'lupus': 'Lupus', 'nấm da': 'Nấm da', 'nam da': 'Nấm da', 'ghe': 'Ghẻ', 'ghẻ': 'Ghẻ',
            'mè đay': 'Mè đay', 'mề đay': 'Mè đay', 'me day': 'Mè đay', 'mày đay': 'Mè đay',
            'zona': 'Zona', 'zona thần kinh': 'Zona', 'hiv': 'Hiv', 'vảy nến': 'Vảy nến', 'vay nen': 'Vảy nến'
        }
        for alias, canon in alias_map.items():
            if alias in lm or alias in summary_lc:
                logger.info(f"Heuristic detected explicit disease mention: {alias} -> {canon}")
                intent = 'disease'
                detected_disease = canon
                break
        symptom_keywords = ['triệu chứng', 'trieu chung', 'bệnh này', 'benh nay', 'dấu hiệu', 'dau hieu']
        if any(k in lm for k in symptom_keywords):
            session_dx = _disease_display_name((consult.top_diagnosis or '').strip())
            allowed_diseases = ['Lupus', 'Nấm da', 'Ghẻ', 'Mè đay', 'Zona', 'Hiv', 'Vảy nến']
            if session_dx in allowed_diseases:
                logger.info(f"Heuristic override to disease intent using session diagnosis: {session_dx}")
                intent = 'disease'
                # Seed a detected_disease variable in outer scope via closure-like local; will be re-used below
                detected_disease = session_dx

    
    if intent == 'disease':
       
        session_dx_ctx = _disease_display_name((consult.top_diagnosis or '').strip())
        enriched_summary = (f"Chẩn đoán hệ thống: {session_dx_ctx}. " + summary).strip()
        detect_disease_prompt = PromptLLM.DETECT_DISEASE.format(summary=enriched_summary)
        logger.info("consult_message detect_disease start")
        matched_symptoms = []
        other_candidates = []
        if not detected_disease:
            raw_dx = call_llm(summary, detect_disease_prompt)
            parsed = _parse_detect_disease_output(raw_dx)
            detected_disease = parsed.get('top') or _extract_disease(raw_dx)
            matched_symptoms = parsed.get('matched', [])
            other_candidates = parsed.get('others', [])
            logger.info(f"consult_message detect_disease done raw={raw_dx} -> parsed={parsed}")
        else:
            logger.info(f"consult_message using heuristic detected_disease={detected_disease}")

        normalized = _disease_display_name((detected_disease or '').strip())

        symptoms_map = {
            'Lupus': [
                'Ban đỏ hình cánh bướm qua sống mũi',
                'Nhạy cảm ánh nắng',
                'Mệt mỏi, đau khớp, rụng tóc',
            ],
            'Nấm da': [
                'Tổn thương hình tròn, viền rõ, lành ở giữa',
                'Ngứa tăng khi ra mồ hôi hoặc nóng',
                'Có thể lây trong gia đình/tiếp xúc gần',
            ],
            'Ghẻ': [
                'Ngứa dữ dội về đêm',
                'Đường hầm nhỏ ngoằn ngoèo, mụn nước li ti',
                'Lây cho người thân',
            ],
            'Mè đay': [
                'Mảng đỏ/sẩn phù xuất hiện nhanh rồi tự hết vài giờ',
                'Ngứa kèm nóng rát/châm chích',
                'Liên quan thức ăn/thuốc/yếu tố lạ',
            ],
            'Zona': [
                'Đau rát hoặc tê buốt trước khi nổi mụn',
                'Mụn nước theo dải một bên cơ thể',
                'Tiền sử thủy đậu',
            ],
            'Hiv': [
                'Quan hệ không an toàn/dùng chung kim tiêm',
                'Tổn thương vùng sinh dục/hậu môn',
                'Sụt cân/sốt nhẹ kéo dài',
            ],
            'Vảy nến': [
                'Mảng đỏ phủ vảy trắng bạc',
                'Xuất hiện ở khuỷu tay, đầu gối, móng tay, móng chân hoặc da đầu',
                'Ngứa, rát nhẹ hoặc đau ở vùng da tổn thương kèm theo nứt nẻ, chảy máu khi cạo vảy',
            ],
        }
        # Build candidate list if detection sparse
        candidate_list = other_candidates or []
        if (not matched_symptoms or len(matched_symptoms) <= 1) and not candidate_list:
            scored = _score_candidates(enriched_summary, symptoms_map, top_n=3)
            logger.info(f"Scored candidates fallback: {scored}")
            candidate_list = [c['disease'] for c in scored]
            if not matched_symptoms and scored:
                matched_symptoms = scored[0]['matches']

        # Create a unified system prompt that asks the model to reply naturally (not a rigid template)
        system_prompt = (
            "Bạn là trợ lý tư vấn da liễu. Trả lời bằng tiếng Việt, tự nhiên, thân thiện và thận trọng. KHÔNG khẳng định chẩn đoán; dùng cụm từ như 'Tôi nghi ngờ' hoặc 'Có thể' khi cần. "
            "Sử dụng các dữ liệu bên dưới để so sánh và giải thích ngắn gọn, nhưng KHÔNG trả lời theo một mẫu cứng hay in định dạng. Trả lời trực tiếp cho người dùng, ngắn gọn và rõ ràng. "
            "Không mở đầu bằng header cố định như 'Dựa trên thông tin bạn cung cấp' hoặc in ra cấu trúc 4-5 đoạn cố định. Bắt đầu trả lời trực tiếp với một câu mở đầu tự nhiên."
        )

        # Append structured context to the system prompt
        system_prompt += "\n\n--- DỮ LIỆU ---\n"
        system_prompt += f"User input: {user_msg}\n"
        system_prompt += f"Tóm tắt ngắn (summary): {enriched_summary}\n"
        system_prompt += f"Detected disease (model/heuristic): {normalized if normalized else 'Không xác định'}\n"
        system_prompt += f"Matched symptoms from detection: {', '.join(matched_symptoms) if matched_symptoms else 'None'}\n"
        system_prompt += f"Candidate diseases (nếu chưa chắc): {', '.join(candidate_list) if candidate_list else 'None'}\n"
        # Append canonical symptom lists so the LLM can compare and justify matches
        symptoms_full_lines = []
        for dname, s_list in symptoms_map.items():
            symptoms_full_lines.append(f"{dname}: {', '.join(s_list)}")
        symptoms_full_text = "\n".join(symptoms_full_lines)
        system_prompt += f"\nDanh sách triệu chứng chuẩn cho các bệnh:\n{symptoms_full_text}\n"

        system_prompt += (
            "\nHƯỚNG DẪN: Nếu 'Detected disease' là một bệnh cụ thể (không phải 'Không xác định'), hãy ưu tiên giải thích cho bệnh đó và chỉ dùng 'Candidate diseases' khi bạn thực sự không chắc (candidate_list không rỗng). "
            "Khi giải thích, chỉ dùng các 'Matched symptoms' để chứng minh vì sao nghi ngờ bệnh đó. Nếu không chắc, liệt kê ngắn (1-3) các khả năng khác kèm lý do ngắn. Luôn kết thúc bằng lời khuyên khi nào cần khám/xét nghiệm. "
            "KHÔNG chèn giải thích kỹ thuật về cách suy luận; KHÔNG in ra header cố định hay template cứng. Trả lời tự nhiên và ngắn gọn."
        )

        # Call the LLM to generate the full reply (no manual concatenation)
        # Use the raw user message as the user content so the model can prioritize user's wording,
        # and increase temperature slightly to encourage a more natural tone.
        body = call_llm(user_msg or enriched_summary, system_prompt, temperature=0.45)
        reply = body
    else:
        # Intent is 'other' — use a general answer prompt (not disease-specific or prevention-focused)
        # Prioritize the short summary but pass the raw user input as the user content
        general_prompt = PromptLLM.GENERAL_ANSWER.format(question=summary or user_msg)
        # Call the LLM with the user's raw message as content so it can prioritize user wording
        reply = call_llm(user_msg or summary, general_prompt)

    messages = consult.messages + [{'role': 'user', 'content': user_msg}, {'role': 'assistant', 'content': reply}]
    consult.messages = messages
    consult.save()
    logger.info(f"consult_message saved session_id={consult.id} reply_len={len(reply or '')}")

    resp_payload = {
        'session_id': consult.id,
        'reply': reply,
        'intent': intent,
        'detected_disease': normalized if intent == 'disease' else '',
        'matched_symptoms': matched_symptoms,
        'candidate_list': candidate_list,
    }

    return Response(ConsultResponseSerializer(resp_payload).data, status=status.HTTP_200_OK)
