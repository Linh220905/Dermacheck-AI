# DermaCheckAI

[![Python](https://img.shields.io/badge/Python-3.8+-blue.svg)](https://python.org)
[![Django](https://img.shields.io/badge/Django-4.2.7-green.svg)](https://djangoproject.com)
[![Laravel](https://img.shields.io/badge/Laravel-12.0-red.svg)](https://laravel.com)
[![PyTorch](https://img.shields.io/badge/PyTorch-2.1.0-orange.svg)](https://pytorch.org)

DermaCheckAI là một hệ thống AI toàn diện để chẩn đoán và tư vấn các bệnh về da. Hệ thống kết hợp giữa mô hình deep learning để phân loại bệnh da và chatbot thông minh để tư vấn y tế.

## 🌟 Tính năng chính

### 🔬 Chẩn đoán AI
- **Phân loại bệnh da tự động**: Sử dụng mô hình ConvNeXtV2 được huấn luyện trên dataset bệnh da
- **Hỗ trợ 8 loại bệnh**: Bình thường, Ghẻ, HPV, Lupus, Mề đay, Nấm da, Vảy nến, Zona
- **Độ chính xác cao**: Cung cấp top 2 dự đoán với độ tin cậy
- **Xử lý ảnh thông minh**: Tự động tiền xử lý và chuẩn hóa ảnh đầu vào

### 💬 Chatbot tư vấn y tế
- **Triage thông minh**: Hệ thống hỏi đáp để thu hẹp chẩn đoán
- **Tư vấn 1:1**: Chatbot tư vấn chi tiết sau khi có kết quả chẩn đoán
- **Tích hợp LLM**: Sử dụng Google Gemini và OpenAI để tạo phản hồi thông minh
- **Lưu trữ lịch sử**: Theo dõi toàn bộ quá trình tư vấn

### 🏥 Quản lý phòng khám
- **Dashboard quản trị**: Giao diện quản lý cho admin
- **Quản lý bệnh nhân**: Theo dõi lịch sử khám và tư vấn
- **Báo cáo thống kê**: Thống kê số liệu khám bệnh
- **Tích hợp phòng khám**: Hệ thống hỗ trợ nhiều phòng khám

## 🏗️ Kiến trúc hệ thống

```
DermaCheckAI/
├── API/                    # Backend Django (AI & API)
│   ├── derma_predict/      # Module chính cho AI
│   │   ├── ai_model.py     # Mô hình ConvNeXtV2
│   │   ├── models.py       # Database models
│   │   ├── views.py        # API endpoints
│   │   └── serializers.py  # Data serialization
│   ├── media/              # Lưu trữ ảnh
│   └── requirements.txt    # Python dependencies
└── DermaAI/               # Frontend Laravel
    ├── app/               # Controllers & Models
    ├── resources/         # Views & Assets
    └── routes/            # Web routes
```

### Công nghệ sử dụng

**Backend AI (Django)**
- Django 4.2.7 + Django REST Framework
- PyTorch 2.1.0 + ConvNeXtV2
- Timm (vision models)
- OpenAI API + Google Gemini
- Pillow (image processing)

**Frontend (Laravel)**
- Laravel 12.0
- PHP 8.2+
- Blade templating
- Vite (asset bundling)

## 🚀 Cài đặt

### Yêu cầu hệ thống
- Python 3.8+
- PHP 8.2+
- Composer

### 1. Clone repository
```bash
git clone <repository-url>
cd DermaCheckAI
```

### 2. Cài đặt Backend (Django)
```bash
cd API
python -m venv venv
source venv/bin/activate  # Linux/Mac
# hoặc venv\Scripts\activate  # Windows

pip install -r requirements.txt
```

### 3. Cài đặt Frontend (Laravel)
```bash
cd DermaAI
composer install
```

### 4. Cấu hình môi trường

**Backend (.env)**
```bash
# API Keys
GEMINI_API_KEY=your_gemini_api_key
OPENAI_API_KEY=your_openai_api_key
VLLM_1=your_vllm_endpoint

# Database
DATABASE_URL=sqlite:///db.sqlite3

# Django
SECRET_KEY=your_secret_key
DEBUG=True
ALLOWED_HOSTS=localhost,127.0.0.1
```

**Frontend (.env)**
```bash
APP_NAME=DermaCheckAI
APP_ENV=local
APP_KEY=base64:your_app_key
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 5. Tải model AI

**Tải model từ Google Drive:**
https://drive.google.com/drive/folders/1OciwqIJ8nivTjHbfTqKYBQQ2HHmHHX3O?usp=sharing

### 6. Khởi tạo database
```bash
# Backend
cd API
python manage.py migrate
python manage.py createsuperuser

# Frontend
cd DermaAI
php artisan migrate
php artisan db:seed
```

## 🙏 Acknowledgments

- ConvNeXtV2 model từ Meta AI
- Google Gemini API cho LLM capabilities
- Django và Laravel communities
- Medical professionals cho validation

---

**⚠️ Lưu ý quan trọng**: Hệ thống này chỉ mang tính chất hỗ trợ và tham khảo. Không thay thế cho chẩn đoán của bác sĩ chuyên khoa. Luôn tham khảo ý kiến chuyên môn y tế cho các quyết định điều trị.


