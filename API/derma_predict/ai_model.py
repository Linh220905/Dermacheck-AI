import torch
import torch.nn as nn
from torchvision import transforms
from PIL import Image
import timm
import os
from ultralytics import YOLO
import logging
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

class DermaAIModel:
    def __init__(self, model_path="convnextv2_skin.pth"):
        self.model_path = model_path
        self.class_names = ['binhthuong', 'Ghe', 'HPV', 'Lupus', 'Me day', 'Nam da', 'Vay nen', 'Zona']
        self.num_classes = len(self.class_names)
        
        # Tiền xử lý
        self.transform = transforms.Compose([
            transforms.Resize((224, 224)),
            transforms.ToTensor(),
            transforms.Normalize([0.5, 0.5, 0.5], [0.5, 0.5, 0.5])
        ])
        
        # Load model
        self.device = torch.device("cuda" if torch.cuda.is_available() else "cpu")
        self.model = timm.create_model("convnextv2_tiny.fcmae_ft_in22k_in1k", pretrained=False, num_classes=self.num_classes)
        
        # Kiểm tra file model có tồn tại không
        if os.path.exists(model_path):
            checkpoint = torch.load(model_path, map_location=self.device)
            # Lấy đúng state_dict trong checkpoint
            state_dict = checkpoint.get("model_state", checkpoint)
            # Load vào model, strict=False để bỏ qua head nếu khác số lớp
            self.model.load_state_dict(state_dict, strict=False)
        else:
            print(f"Warning: Model file {model_path} not found. Using untrained model.")
            
        self.model.to(self.device)
        self.model.eval()
    
    def predict(self, image_path):
        """
        Dự đoán bệnh da từ ảnh
        Returns: dict với top 2 predictions và confidence
        """
        try:
            img = Image.open(image_path).convert("RGB")
            img_tensor = self.transform(img).unsqueeze(0).to(self.device)

            with torch.no_grad():
                outputs = self.model(img_tensor)
                probs = torch.softmax(outputs, dim=1).cpu().numpy()[0]

            # Lấy top 2 predictions
            top2_idx = probs.argsort()[-2:][::-1]
            top2_probs = probs[top2_idx]
            top2_labels = [self.class_names[i] for i in top2_idx]
            logger.info(f"Top 2 labels: {top2_labels}")
            
            # Nếu nhãn đầu tiên là binhthuong thì trả về luôn, bỏ qua ngưỡng
            if (top2_labels[0] or '').lower() == 'binhthuong':
                message = "Bạn không mắc bệnh"
                logger.info("Top-1 is binhthuong -> returning normal without threshold check")
                return {
                    'prediction_1': 'binhthuong',
                    'confidence_1': float(top2_probs[0] * 100),
                    'prediction_2': top2_labels[1],
                    'confidence_2': float(top2_probs[1] * 100),
                    'message': message
                }
            
            # Kiểm tra ngưỡng xác suất cho các trường hợp khác
            if top2_probs[0] < 0.3:
                message = "Không xác định được bệnh da"
            else:
                message = f"Dự đoán: {top2_labels[0]} ({top2_probs[0]*100:.1f}%), {top2_labels[1]} ({top2_probs[1]*100:.1f}%)"
            logger.info(f"Disease prediction: {message}")
            return {
                'prediction_1': top2_labels[0],
                'confidence_1': float(top2_probs[0] * 100),
                'confidence_2': float(top2_probs[1] * 100),
                'prediction_2': top2_labels[1],
                'message': message
            }
            
        except Exception as e:
            return {
                'prediction_1': 'Lỗi',
                'confidence_1': 0.0,
                'confidence_2': 0.0,
                'prediction_2': 'Lỗi',
                'message': f'Lỗi xử lý ảnh: {str(e)}'
            }

class YoloSkinSegment:
    def __init__(self, model_path="best123.pt"):
        self.model = YOLO(model_path)

    def is_skin(self, image_path, conf_thres=0.5):
        """
        Trả về True nếu phát hiện vùng da, False nếu không.
        """
        results = self.model(image_path, conf=conf_thres)
        for r in results:
            if len(r.boxes) > 0:
                return True
        return False

ai_model = None

def get_ai_model():
    global ai_model
    if ai_model is None:
        ai_model = DermaAIModel()
    return ai_model