class PromptLLM:
    # Prompt tóm tắt câu hỏi người dùng kèm memory
    SUMMARIZE_QUESTION = """
    Bạn là trợ lý AI y tế. Mục tiêu: TRẢ VỀ MỘT TÓM TẮT RẤT NGẮN (1-2 câu) về ý chính của CÂU HỎI HIỆN TẠI (Question) bằng tiếng Việt. ƯU TIÊN nội dung trong Question hơn là memory. Chỉ dùng phần memory nếu thực sự cần thiết để hiểu ngữ cảnh (ví dụ: "đã từng được chẩn đoán X"), và nếu dùng thì hãy đưa thành một cụm ngắn.

    Qui tắc chi tiết:
    - Luôn bắt đầu bằng tóm tắt ý chính của Question (1 câu ngắn). Nếu Question là cảm ơn/tiền thoại xã giao, tóm tắt tương ứng (ví dụ: 'Lời cảm ơn').
    - Chỉ thêm 1 dòng phụ ngắn (nếu cần) từ Memory khi Memory có thông tin quan trọng liên quan trực tiếp tới câu hỏi (ví dụ: kết luận chẩn đoán trước đó: 'trước đó được chẩn đoán X').
    - KHÔNG dùng Memory để đưa ra chẩn đoán nếu Question không yêu cầu; tránh suy diễn.
    - Trả lời bằng tiếng Việt, thật ngắn gọn, không thêm gạch đầu dòng hay giải thích dài.

    Memory:
    {memory}

    Câu hỏi mới:
    {question}

    Tóm tắt (1-2 câu, tiếng Việt):
    """

    DETECT_INTENT = """
You are an expert system that determines whether a user's message is asking about a skin disease or not.

Input:
Question: {question}
Summary: {summary}

Task:
Return ONLY one of the two words (in Vietnamese, exact case as below):
- Disease
- Other

Rules (must follow exactly):
0) PRIORITIZE the current Question text over the Summary. The Summary is context/memory; if the Question itself is short social text (thanks/bye), classify as Other even if the Summary mentions a disease.
1) If the Question or the Summary explicitly mentions a disease name (any of: Lupus, Nấm da, Ghẻ, Mè đay, Zona, Hiv, Vảy nến or common variants/aliases), return "Disease".
2) If the Question clearly asks about symptoms, diagnosis, treatment, prevention, or asks for help related to skin conditions, return "Disease".
3) If the Question is social/chit-chat (thanks, greetings, bye) or a short acknowledgement, return "Other". Examples of social text: 'cảm ơn', 'cam on', 'thanks', 'tks', 'tạm biệt', 'bye', 'ok, cảm ơn'.
4) Answer in Vietnamese only and return the single word (no punctuation, no explanation, no extra text).

Examples (must follow):
Question: Tôi muốn biết triệu chứng bệnh vảy nến
Summary: Người dùng trước đó mô tả vảy nến
Output: Disease

Question: Cảm ơn bạn
Summary: Tóm tắt: Người dùng hỏi về vảy nến trước đó
Output: Other

Question: Tôi bị da ngứa, nổi mẩn đỏ, muốn biết có phải mè đay không?
Summary: (any)
Output: Disease

Question: Bye
Summary: User had described symptoms earlier
Output: Other
"""


    # Prompt xác định bệnh từ mô tả triệu chứng
    DETECT_DISEASE = """
    Bạn là trợ lý AI y tế. Dưới đây là phần tóm tắt triệu chứng của người dùng.
    Nhiệm vụ: phân tích triệu chứng và trả về kết quả ngắn gọn, có cấu trúc theo định dạng bên dưới.

    Các bệnh có thể: Lupus, Nấm da, Ghẻ, Mè đay, Zona, Hiv, Vảy nến.

    Triệu chứng:
    {summary}

    Yêu cầu đầu ra (bắt buộc): Trả về ***3 dòng***, không giải thích thêm, định dạng chính xác như mẫu:
    Top: <tên_bệnh_
>Matched: <danh sách các triệu chứng từ input phù hợp, cách nhau bằng dấu phẩy>
    Others: <các bệnh khác nghi ngờ, cách nhau bằng dấu phẩy hoặc 'None'>

    Ví dụ:
    Top: Mè đay
    Matched: ngứa, mảng đỏ, xuất hiện nhanh
    Others: Lupus, Nấm da

    Nếu không thể xác định, trả:
    Top: Không xác định
    Matched: None
    Others: None

    LƯU Ý: Các tên bệnh phải là một trong danh sách nêu trên hoặc 'Không xác định'.
    """

    # Prompt trả lời chung cho intent other
    GENERAL_ANSWER = """
    Bạn là trợ lý AI y tế da liễu. Hãy trả lời ngắn gọn, dễ hiểu, đúng chuyên môn cho câu hỏi sau:
    
    {question}
    
    Trả lời:
    """