<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DermaCheck AI - Dashboard</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Styles -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-links a {
            color: #4a5568;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .nav-links a:hover {
            color: #667eea;
        }
        
        .nav-links a.active {
            color: #667eea;
            font-weight: 600;
        }

        .guest-badge {
            background: #fff7ed;
            color: #92400e;
            padding: 6px 10px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            font-weight: 600;
            margin-left: 12px;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .welcome-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1rem;
        }
        
        .welcome-subtitle {
            font-size: 1.2rem;
            color: #718096;
            margin-bottom: 2rem;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
        }
        
        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: #718096;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .feature-button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .feature-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .user-info {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .user-info h3 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .user-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .user-detail {
            padding: 1rem;
            background: #f7fafc;
            border-radius: 8px;
        }
        
        .user-detail label {
            font-weight: 600;
            color: #4a5568;
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .user-detail span {
            color: #2d3748;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }
            
            .nav-links {
                flex-direction: column;
                gap: 1rem;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .welcome-section {
                padding: 2rem 1rem;
            }
            
            .welcome-title {
                font-size: 2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .modal-content {
                width: 95%;
                margin: 2% auto;
                padding: 1rem;
                height: 90vh;
            }
            
            #consultModal .modal-content {
                width: 98%;
                height: 95vh;
            }
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 20px;
            width: 90%;
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            position: relative;
        }
        
        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #aaa;
        }
        
        .close:hover {
            color: #000;
        }
        
        .upload-area {
            border: 2px dashed #667eea;
            border-radius: 15px;
            padding: 3rem;
            text-align: center;
            margin: 1rem 0;
            background: #f8fafc;
            transition: all 0.3s ease;
        }
        
        .upload-area:hover {
            border-color: #764ba2;
            background: #f1f5f9;
        }
        
        .upload-area.dragover {
            border-color: #764ba2;
            background: #e0e7ff;
        }
        
        .upload-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        
        .file-input {
            display: none;
        }
        
        .upload-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            margin: 1rem 0;
        }
        
        .upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .upload-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            margin: 1rem 0;
        }
        
        .result-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 15px;
            display: none;
        }

        .chat-section {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            display: none;
            max-height: 50vh;
            overflow-y: auto;
        }

        .question-item {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            background: #f9fafb;
            margin-bottom: 0.75rem;
        }

        .question-item.answered {
            background: #ecfdf5;
            border: 1px solid #34d399;
        }

        .question-item.current {
            outline: 2px solid #6366f1;
            background: #eef2ff;
        }

        .answered-badge {
            display: inline-block;
            margin-left: 8px;
            padding: 2px 6px;
            font-size: 12px;
            border-radius: 9999px;
            background: #d1fae5;
            color: #065f46;
            vertical-align: middle;
        }

        .answer-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .btn-yes, .btn-no {
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-yes { background: #10b981; color: white; }
        .btn-no { background: #ef4444; color: white; }

        .btn-yes[disabled], .btn-no[disabled], .upload-btn[disabled] {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .result-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1rem;
        }
        
        .prediction-item {
            background: white;
            padding: 1rem;
            border-radius: 10px;
            margin: 0.5rem 0;
            border-left: 4px solid #667eea;
        }
        
        .prediction-name {
            font-weight: 600;
            color: #2d3748;
        }
        
        .prediction-confidence {
            color: #667eea;
            font-weight: 500;
        }
        
        .loading {
            text-align: center;
            padding: 2rem;
        }
        
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">DermaCheck AI</div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('chat-history.index') }}" class="{{ request()->routeIs('chat-history.*') ? 'active' : '' }}">Lịch sử Chat</a>
            @auth
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Đăng xuất</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="logout-btn" style="text-decoration: none; background: #ef4444;">Đăng nhập</a>
                <span class="guest-badge">Khách (Guest)</span>
            @endauth
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome-section">
            @auth
                <h1 class="welcome-title">Chào mừng, {{ Auth::user()->first_name }}!</h1>
                <p class="welcome-subtitle">
                    Bạn đã đăng nhập thành công vào hệ thống DermaCheck AI. 
                    Hãy bắt đầu trải nghiệm công nghệ AI tiên tiến trong chẩn đoán da liễu.
                </p>
            @else
                <h1 class="welcome-title">Chào mừng đến với DermaCheck AI!</h1>
                <p class="welcome-subtitle">
                    Hãy bắt đầu trải nghiệm công nghệ AI tiên tiến trong chẩn đoán da liễu.
                    <br><a href="{{ route('register') }}" style="color: #667eea;">Đăng ký tài khoản</a> để lưu lịch sử và trải nghiệm đầy đủ các tính năng.
                </p>
            @endauth
        </div>
        
        @auth
        <div class="user-info">
            <h3>Thông tin tài khoản</h3>
            <div class="user-details">
                <div class="user-detail">
                    <label>Họ và tên:</label>
                    <span>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                </div>
                <div class="user-detail">
                    <label>Email:</label>
                    <span>{{ Auth::user()->email }}</span>
                </div>
                <div class="user-detail">
                    <label>Số điện thoại:</label>
                    <span>{{ Auth::user()->phone }}</span>
                </div>
                <div class="user-detail">
                    <label>Ngày sinh:</label>
                    <span>{{ Auth::user()->birth_date->format('d/m/Y') }}</span>
                </div>
                <div class="user-detail">
                    <label>Giới tính:</label>
                    <span>
                        @if(Auth::user()->gender == 'male')
                            Nam
                        @elseif(Auth::user()->gender == 'female')
                            Nữ
                        @else
                            Khác
                        @endif
                    </span>
                </div>
                <div class="user-detail">
                    <label>Ngày tham gia:</label>
                    <span>{{ Auth::user()->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
        @else
        
        @endauth
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📷</div>
                <h3 class="feature-title">Tải ảnh phân tích</h3>
                <p class="feature-description">
                    Tải lên ảnh vùng da cần kiểm tra để AI phân tích và đưa ra chẩn đoán sơ bộ.
                </p>
                <button onclick="openUploadModal()" class="feature-button">Bắt đầu phân tích</button>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">💬</div>
                <h3 class="feature-title">Chatbot</h3>
                <p class="feature-description">
                    Trò chuyện với trợ lý tư vấn y khoa. Bạn có thể bắt đầu bất cứ lúc nào.
                </p>
                <button class="feature-button" onclick="openStandaloneConsult()">Mở chatbot</button>
            </div>
            

            
            <div class="feature-card">
                <div class="feature-icon">📝</div>
                <h3 class="feature-title">Cập nhật hồ sơ</h3>
                <p class="feature-description">
                    Cập nhật thông tin cá nhân và lịch sử bệnh án của bạn.
                </p>
                <button class="feature-button" onclick="updateProfile()">Cập nhật hồ sơ</button>
            </div>
            

            
            <div class="feature-card">
                <div class="feature-icon">👨‍⚕️</div>
                <h3 class="feature-title">Tư vấn chuyên gia</h3>
                <p class="feature-description">
                    Kết nối với các bác sĩ da liễu để được tư vấn chuyên sâu về tình trạng da.
                </p>
                <button class="feature-button" onclick="bookConsultation()">Đặt lịch tư vấn</button>
            </div>
            

            

        </div>
    </div>
    
    <!-- Upload Modal -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeUploadModal()">&times;</span>
            <h2 style="text-align: center; margin-bottom: 2rem; color: #2d3748;">Tải ảnh phân tích</h2>
            
            <div class="upload-area" id="uploadArea" onclick="document.getElementById('imageInput').click()">
                <div class="upload-icon">📷</div>
                <p style="color: #667eea; font-weight: 500; margin-bottom: 0.5rem;">Nhấp để chọn ảnh hoặc kéo thả</p>
                <p style="color: #718096; font-size: 0.9rem;">Hỗ trợ: JPG, PNG, BMP, TIFF (Tối đa 10MB)</p>
            </div>
            
            <input type="file" id="imageInput" class="file-input" accept="image/*" onchange="handleFileSelect(event)">
            
            <div id="imagePreview" style="display: none;">
                <img id="previewImg" class="preview-image" alt="Preview">
                <button onclick="uploadImage()" class="upload-btn" id="uploadBtn">Bắt đầu phân tích</button>
            </div>
            
            <div id="loadingSection" class="loading" style="display: none;">
                <div class="spinner"></div>
                <p>Đang phân tích ảnh...</p>
            </div>
            
            <div id="resultSection" class="result-section">
                <div id="predictionResults"></div>
            </div>
        </div>
    </div>

    <!-- Consult Modal -->
    <div id="consultModal" class="modal">
        <div class="modal-content" style="max-width: 900px; width: 95%; height: 85vh; display: flex; flex-direction: column;">
            <span class="close" onclick="closeConsultModal()">&times;</span>
            <div style="display: flex; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e5e7eb;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                    <span style="color: white; font-size: 1.5rem;">🤖</span>
                </div>
                <div>
                    <h2 style="margin: 0; color: #2d3748; font-size: 1.5rem;">DermaCheck AI Chatbot</h2>
                    <p style="margin: 0; color: #718096; font-size: 0.9rem;">Trợ lý tư vấn da liễu</p>
                </div>
            </div>
            
            <div id="consultMessages" style="flex: 1; overflow-y: auto; padding: 1rem; background: #f8fafc; border-radius: 12px; margin-bottom: 1rem; border: 1px solid #e5e7eb;"></div>
            
            <div style="display: flex; gap: 12px; align-items: center; padding: 1rem; background: white; border-radius: 12px; border: 1px solid #e5e7eb;">
                <input id="consultInput" type="text" placeholder="Nhập câu hỏi của bạn..." 
                       style="flex: 1; padding: 15px; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 1rem; outline: none; transition: all 0.3s ease;" 
                       onkeypress="if(event.key==='Enter') sendConsultMessage()" 
                       onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                       onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'" />
                <button type="button" onclick="sendConsultMessage()" 
                        style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; color: white; padding: 15px 25px; border-radius: 10px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(102, 126, 234, 0.2);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(102, 126, 234, 0.3)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(102, 126, 234, 0.2)'">
                    Gửi
                </button>
            </div>
        </div>
    </div>
    
    <script>
        function openStandaloneConsult() {
            // Mở modal tư vấn riêng biệt (không cần upload ảnh)
            const modal = document.getElementById('consultModal');
            const messagesBox = document.getElementById('consultMessages');
            
            // Clear previous messages
            messagesBox.innerHTML = '';
            
            // Show modal
            modal.style.display = 'block';
            
            // Add welcome message
            appendConsult('assistant', 'Xin chào! Tôi là trợ lý tư vấn DermaCheck AI. Bạn muốn hỏi gì về triệu chứng da liễu của bạn?');
            
            // Tự khởi tạo phiên để lần gửi đầu hoạt động ngay
            startConsultation('Chưa xác định', {}, { openUI: false }).catch(() => {});
        }

        function closeConsultModal() {
            document.getElementById('consultModal').style.display = 'none';
        }
        // API URL - Gọi qua proxy của Laravel để cùng origin (tránh CORS và lệch cổng)
        const API_URL = '/api/django/predict/';
        
        let selectedFile = null;
        
        function openUploadModal() {
            document.getElementById('uploadModal').style.display = 'block';
            resetModal();
        }
        
        function closeUploadModal() {
            document.getElementById('uploadModal').style.display = 'none';
            resetModal();
        }
        
        function resetModal() {
            selectedFile = null;
            // Reset chat/consult state
            currentSessionId = null;
            currentQuestions = [];
            answers = [];
            consultSessionId = null;
            currentTopDiagnosis = null;
            currentProbs = {};
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('loadingSection').style.display = 'none';
            document.getElementById('resultSection').style.display = 'none';
            document.getElementById('imageInput').value = '';
            const predictionResults = document.getElementById('predictionResults');
            if (predictionResults) predictionResults.innerHTML = '';
            
            // Reset upload area và hiển thị lại
            const uploadArea = document.getElementById('uploadArea');
            uploadArea.style.display = 'block';
            uploadArea.innerHTML = `
                <div class="upload-icon">📷</div>
                <p style="color: #667eea; font-weight: 500; margin-bottom: 0.5rem;">Nhấp để chọn ảnh hoặc kéo thả</p>
                <p style="color: #718096; font-size: 0.9rem;">Hỗ trợ: JPG, PNG, BMP, TIFF (Tối đa 10MB)</p>
            `;
        }
        
        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                // Kiểm tra kích thước file (10MB)
                if (file.size > 10 * 1024 * 1024) {
                    alert('File quá lớn. Vui lòng chọn file nhỏ hơn 10MB.');
                    return;
                }
                
                // Kiểm tra định dạng file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/bmp', 'image/tiff'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Định dạng file không được hỗ trợ. Vui lòng chọn file JPG, PNG, BMP hoặc TIFF.');
                    return;
                }
                
                selectedFile = file;
                displayImagePreview(file);
            }
        }
        
        function displayImagePreview(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('uploadArea').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
        
        async function uploadImage() {
            if (!selectedFile) {
                alert('Vui lòng chọn ảnh trước khi phân tích.');
                return;
            }
            
            const formData = new FormData();
            formData.append('image', selectedFile);
            
            // Hiển thị loading
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('loadingSection').style.display = 'block';
            document.getElementById('resultSection').style.display = 'none';
            
            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
                
                const result = await parseJSONSafe(response);
                
                // Ẩn loading
                document.getElementById('loadingSection').style.display = 'none';
                
                if (response.ok && result) {
                    displayResults(result);
                } else {
                    alert('Lỗi: ' + ((result && result.error) || ('Không thể phân tích ảnh (HTTP ' + response.status + ')')));
                }
            } catch (error) {
                document.getElementById('loadingSection').style.display = 'none';
                alert('Lỗi kết nối: ' + error.message);
            }
        }

        async function parseJSONSafe(response) {
            try {
                const ct = response.headers.get('content-type') || '';
                if (ct.includes('application/json')) {
                    return await response.json();
                }
                // Fallback: read text to surface server error
                const text = await response.text();
                console.error('Non-JSON response:', text);
                return null;
            } catch (e) {
                console.error('JSON parse error', e);
                return null;
            }
        }
        
        function displayResults(result) {
            const resultSection = document.getElementById('resultSection');
            const predictionResults = document.getElementById('predictionResults');
            
            // Reset chat/consult state before rendering new questions
            currentSessionId = null;
            currentQuestions = [];
            answers = [];
            consultSessionId = null;

            // Nếu prediction_1 là 'Không xác định' thì chỉ hiển thị message và nút upload lại
            if (result.prediction_1 === 'Không xác định') {
                predictionResults.innerHTML = `
                    <div style="padding: 1.5rem; background: #fffbe6; border: 1px solid #facc15; color: #b45309; border-radius: 8px; text-align: center;">
                        <strong>Ảnh không phải là vùng da hoặc không thể xác định.</strong><br/>
                        ${result.message ? `<div style='margin-top:8px;'>${result.message}</div>` : ''}
                    </div>
                    <div style="margin-top: 1rem; display:flex; gap:8px; justify-content:center;">
                        <button type="button" onclick="resetForNewUpload()" class="upload-btn" style="background: #10b981; border: none; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 500;">Upload ảnh khác</button>
                    </div>
                `;
                resultSection.style.display = 'block';
                return;
            }
            predictionResults.innerHTML = `
                <h3 class="result-title">Vui lòng trả lời các câu hỏi dưới đây để chuẩn đoán được chính xác hơn</h3>
                <div id="chatSection" class="chat-section"></div>
                <div id="finalDiagnosis" style="display:none; margin-top: 1rem; padding: 1rem; background: #ecfeff; border: 1px solid #06b6d4; color: #0e7490; border-radius: 8px;"></div>
                <div style=\"margin-top: 1rem; display:flex; gap:8px; justify-content:center;\">
                    <button type=\"button\" onclick=\"resetForNewUpload()\" class=\"upload-btn\" style=\"background: #10b981; border: none; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 500;\">Upload ảnh khác</button>
                    <button type=\"button\" id=\"consultBtn\" onclick=\"startConsultation(currentTopDiagnosis, currentProbs)\" class=\"upload-btn\" style=\"background:#06b6d4; display:none; border:none; color:white; padding:0.75rem 1.5rem; border-radius:8px; cursor:pointer; font-weight:500;\">Tư vấn với chatbot</button>
                </div>
            `;
            
            resultSection.style.display = 'block';
            // Start chatbot
            if (result.prediction_id) {
                startChat(result.prediction_id);
            }
        }

        // ---- Chatbot integration ----
        const CHAT_START_URL = '/api/django/chat/start/';
        const CHAT_ANSWER_URL = '/api/django/chat/answer/';
        let currentSessionId = null;
        let currentQuestions = [];
        let answers = [];
        let finalTopDiagnosis = null;
        let finalProbs = {};
        let currentTopDiagnosis = null;
        let currentProbs = {};

        async function startChat(predictionId) {
            try {
                const res = await fetch(CHAT_START_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ prediction_id: predictionId })
                });
                const data = await parseJSONSafe(res);
                if (!res.ok || !data) throw new Error((data && data.error) || 'Không khởi tạo được phiên chat');
                currentSessionId = data.session_id;
                currentQuestions = data.questions || [];
                answers = new Array(currentQuestions.length).fill(null);
                // If không có câu hỏi, tự động tính xác suất từ base_confidences và hiển thị ngay
                if (!currentQuestions.length && Array.isArray(data.base_confidences) && Array.isArray(data.diseases)) {
                    // Nếu chỉ có 1 disease và là 'Bình thường' thì show luôn
                    if (data.diseases.length === 1 && (data.diseases[0] || '').toLowerCase() === 'bình thường') {
                        showFinalDiagnosis({ top_diagnosis: data.diseases[0], final_probabilities: {} });
                    } else {
                        const probs = {};
                        let sum = 0;
                        data.diseases.forEach((d, i) => { const p = data.base_confidences[i] || 0; probs[d] = p; sum += p; });
                        if (sum > 0) { Object.keys(probs).forEach(k => probs[k] = probs[k] / sum); }
                        const diseaseCounts = {};
                        data.questions.forEach(q => {
                            const disease = q.disease;
                            diseaseCounts[disease] = (diseaseCounts[disease] || 0) + 1;
                        });
                        const maxQuestions = Math.max(...Object.values(diseaseCounts));
                        const topDiseases = Object.keys(diseaseCounts).filter(d => diseaseCounts[d] === maxQuestions);
                        let top;
                        if (topDiseases.length === 1) {
                            top = topDiseases[0];
                        } else {
                            top = topDiseases.reduce((a, b) => probs[a] >= probs[b] ? a : b);
                        }
                        showFinalDiagnosis({ top_diagnosis: top, final_probabilities: {} });
                    }
                } else {
                    renderQuestions();
                }
            } catch (e) {
                console.error(e);
            }
        }

        function renderQuestions() {
            const chat = document.getElementById('chatSection');
            if (!currentQuestions.length) { chat.style.display = 'none'; return; }
            chat.style.display = 'block';
            chat.innerHTML = `
                <h3 style="margin-bottom: 0.75rem; color:#111827">Câu hỏi bổ sung</h3>
                ${currentQuestions.map((q, idx) => `
                    <div class="question-item">
                        <div style="font-weight:600; color:#1f2937">${q.text}</div>
                        <div class="answer-buttons">
                            <button type="button" class="btn-yes" onclick="setAnswer(${idx}, 'yes')">Có</button>
                            <button type="button" class="btn-no" onclick="setAnswer(${idx}, 'no')">Không</button>
                        </div>
                    </div>
                `).join('')}
                <div style="text-align:right; margin-top: 0.5rem;">
                    <button type="button" class="upload-btn" onclick="submitAnswers()">Gửi trả lời</button>
                </div>
            `;
            // Highlight first question
            const first = chat.querySelector('.question-item');
            if (first) first.classList.add('current');
        }

        function setAnswer(idx, value) {
            answers[idx] = value;
            // Mark UI as answered
            const chat = document.getElementById('chatSection');
            const items = chat.querySelectorAll('.question-item');
            if (items[idx]) {
                items[idx].classList.remove('current');
                items[idx].classList.add('answered');
                const titleEl = items[idx].querySelector('div');
                if (titleEl && !items[idx].querySelector('.answered-badge')) {
                    const badge = document.createElement('span');
                    badge.className = 'answered-badge';
                    badge.textContent = value === 'yes' ? 'Đã chọn: Có' : 'Đã chọn: Không';
                    titleEl.appendChild(badge);
                } else if (titleEl) {
                    const badge = items[idx].querySelector('.answered-badge');
                    badge.textContent = value === 'yes' ? 'Đã chọn: Có' : 'Đã chọn: Không';
                }
                // Disable buttons after answer
                const btns = items[idx].querySelectorAll('button');
                btns.forEach(b => b.setAttribute('disabled', 'disabled'));
            }
            // Auto scroll to next question
            const nextIdx = idx + 1;
            if (items[nextIdx]) {
                items[nextIdx].classList.add('current');
                items[nextIdx].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        async function submitAnswers() {
            if (!currentSessionId) return;
            if (answers.some(a => a === null)) {
                alert('Vui lòng trả lời tất cả câu hỏi.');
                return;
            }
            try {
                const res = await fetch(CHAT_ANSWER_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ session_id: currentSessionId, answers })
                });
                const data = await parseJSONSafe(res);
                if (!res.ok || !data) throw new Error((data && data.error) || 'Không gửi được trả lời');
                
                // Lưu lịch sử chẩn đoán
                await saveDiagnosisHistory(data);
                
                showFinalDiagnosis(data);
            } catch (e) {
                alert('Lỗi: ' + e.message);
            }
        }
        
        async function saveDiagnosisHistory(data) {
            try {
                console.log('Saving diagnosis history:', data);
                
                // Lấy CSRF token từ meta tag
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                
				const response = await fetch('{{ route("chat-history.store", [], false) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        session_id: currentSessionId || 'diagnosis_session',
                        chat_type: 'diagnosis',
                        diagnosis: data.top_diagnosis || null,
                        diagnosis_probabilities: data.final_probabilities || {},
                        user_message: 'Chẩn đoán từ câu hỏi bổ sung',
                        assistant_response: ((data.top_diagnosis || '').toLowerCase() === 'chưa xác định' || (data.top_diagnosis || '').toLowerCase() === 'chua xac dinh')
                            ? 'Chưa xác định được bệnh. Bạn nên theo dõi thêm triệu chứng và đi khám bác sĩ nếu cần.'
                            : `Theo chuẩn đoán bạn bị bệnh **${data.top_diagnosis}**. Vui lòng tới bác sĩ để được tư vấn kỹ hơn, thông tin bác sĩ có trong hệ thống hoặc bạn có thể hỏi chatbot.`
                    })
                });
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Response error:', errorText);
                    throw new Error(`HTTP ${response.status}: ${errorText}`);
                }
                
                const result = await response.json();
                console.log('Save diagnosis history response:', result);
                
                console.log('Diagnosis history saved successfully');
            } catch (e) {
                console.error('Error saving diagnosis history:', e);
            }
        }

        function showFinalDiagnosis(data) {
            const finalBox = document.getElementById('finalDiagnosis');
            const chat = document.getElementById('chatSection');
            chat.style.display = 'none';
            const probs = {}; // ẩn xác suất
            finalTopDiagnosis = data.top_diagnosis;
            finalProbs = probs;
            currentTopDiagnosis = data.top_diagnosis;
            currentProbs = probs;
            if ((data.top_diagnosis || '').toLowerCase() === 'bình thường' || (data.top_diagnosis || '').toLowerCase() === 'binhthuong') {
                finalBox.innerHTML = `Bạn không mắc bệnh.`;
            } else if ((data.top_diagnosis || '').toLowerCase() === 'chưa xác định' || (data.top_diagnosis || '').toLowerCase() === 'chua xac dinh') {
                finalBox.innerHTML = `Chưa xác định được bệnh. Bạn nên theo dõi thêm triệu chứng và đi khám bác sĩ nếu cần.`;
            } else {
                finalBox.innerHTML = `Theo chuẩn đoán bạn bị bệnh **${data.top_diagnosis}**. Vui lòng tới bác sĩ để được tư vấn kỹ hơn, thông tin bác sĩ có trong hệ thống hoặc bạn có thể hỏi chatbot.`;
            }
            finalBox.style.display = 'block';
            // Hiện nút tư vấn cạnh nút Upload ảnh khác
            const btn = document.getElementById('consultBtn');
            if (btn) btn.style.display = 'inline-block';
        }

        // ---- Consultation Chatbot ----
        const CONSULT_START_URL = '/api/django/consult/start/';
        const CONSULT_MESSAGE_URL = '/api/django/consult/message/';
        let consultSessionId = null;

        async function startConsultation(topDiagnosis, probs, options = { openUI: true }) {
            console.log('startConsultation called with:', { topDiagnosis, probs, options });
            try {
                const res = await fetch(CONSULT_START_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ top_diagnosis: topDiagnosis, final_probabilities: probs })
                });
                const data = await parseJSONSafe(res);
                if (!res.ok || !data) throw new Error((data && data.error) || 'Không khởi tạo được phiên tư vấn');
                consultSessionId = data.session_id;
                if (options.openUI) openConsultModal(topDiagnosis);
            } catch (e) {
                console.error('Error in startConsultation:', e);
                alert('Lỗi: ' + e.message);
            }
        }

        function openConsultModal(topDiagnosis) {
            console.log('openConsultModal called with:', topDiagnosis);
            const modal = document.getElementById('consultModal');
            const messagesBox = document.getElementById('consultMessages');
            
            if (!modal) {
                console.error('consultModal not found');
                return;
            }
            
            if (!messagesBox) {
                console.error('consultMessages not found');
                return;
            }
            
            // Clear previous messages
            messagesBox.innerHTML = '';
            
            // Show modal
            modal.style.display = 'block';
            
            // Add welcome message
            appendConsult('assistant', `Xin chào! Tôi là trợ lý tư vấn DermaCheck AI. Tôi thấy bạn vừa được chẩn đoán: **${topDiagnosis}**. Bạn muốn biết thêm gì về tình trạng này?`);
        }

        function appendConsult(role, text) {
            const box = document.getElementById('consultMessages');
            if (!box) return;
            const wrap = document.createElement('div');
            wrap.style.margin = '12px 0';
            wrap.style.display = 'flex';
            wrap.style.flexDirection = role === 'assistant' ? 'row' : 'row-reverse';
            wrap.style.alignItems = 'flex-start';
            wrap.style.gap = '12px';
            
            const avatar = document.createElement('div');
            avatar.style.width = '40px';
            avatar.style.height = '40px';
            avatar.style.borderRadius = '50%';
            avatar.style.display = 'flex';
            avatar.style.alignItems = 'center';
            avatar.style.justifyContent = 'center';
            avatar.style.fontSize = '1.2rem';
            avatar.style.flexShrink = '0';
            
            if (role === 'assistant') {
                avatar.style.background = 'linear-gradient(135deg, #667eea, #764ba2)';
                avatar.innerHTML = '🤖';
            } else {
                avatar.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                avatar.innerHTML = '👤';
            }
            
            const messageDiv = document.createElement('div');
            messageDiv.style.maxWidth = '70%';
            messageDiv.style.padding = '12px 16px';
            messageDiv.style.borderRadius = '18px';
            messageDiv.style.fontSize = '0.95rem';
            messageDiv.style.lineHeight = '1.5';
            
            if (role === 'assistant') {
                messageDiv.style.background = 'white';
                messageDiv.style.border = '1px solid #e5e7eb';
                messageDiv.style.color = '#374151';
            } else {
                messageDiv.style.background = 'linear-gradient(135deg, #667eea, #764ba2)';
                messageDiv.style.color = 'white';
            }
            
            if (role === 'assistant') {
                // Basic sanitize then render **bold** as <strong>
                const escaped = String(text)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
                messageDiv.innerHTML = escaped.replace(/\*\*(.+?)\*\*/g, '<strong>$1<\/strong>');
            } else {
                messageDiv.textContent = text;
            }
            
            wrap.appendChild(avatar);
            wrap.appendChild(messageDiv);
            box.appendChild(wrap);
            box.scrollTop = box.scrollHeight;
        }

        async function sendConsultMessage() {
            const input = document.getElementById('consultInput');
            const text = input.value.trim();
            if (!text) return;
            if (!consultSessionId) {
                // Nếu chưa có session (ví dụ mở từ nút "Mở chatbot"), tạo phiên trước nhưng không thay đổi UI hiện tại
                await startConsultation('Chưa xác định', {}, { openUI: false });
            }
            if (!consultSessionId) return;
            appendConsult('user', text);
            input.value = '';
            try {
                const res = await fetch(CONSULT_MESSAGE_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ session_id: consultSessionId, message: text })
                });
                const data = await parseJSONSafe(res);
                if (!res.ok || !data) throw new Error((data && data.error) || 'Gửi tin nhắn thất bại');
                appendConsult('assistant', data.reply);
                
                // Lưu chat history
                saveChatHistory(text, data.reply);
            } catch (e) {
                appendConsult('assistant', 'Lỗi: ' + e.message);
            }
        }
        
        async function saveChatHistory(userMessage, assistantResponse) {
            try {
                console.log('Saving chat history:', {
                    session_id: consultSessionId || 'standalone',
                    chat_type: 'consultation',
                    diagnosis: currentTopDiagnosis || null,
                    user_message: userMessage,
                    assistant_response: assistantResponse
                });
                
                // Lấy CSRF token từ meta tag
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                
				const response = await fetch('{{ route("chat-history.store", [], false) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        session_id: consultSessionId || 'standalone',
                        chat_type: 'consultation',
                        diagnosis: currentTopDiagnosis || null,
                        diagnosis_probabilities: currentProbs || {},
                        user_message: userMessage,
                        assistant_response: assistantResponse
                    })
                });
                
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Response error:', errorText);
                    
                    // Thử parse JSON error
                    try {
                        const errorJson = JSON.parse(errorText);
                        console.error('Parsed error:', errorJson);
                        throw new Error(`HTTP ${response.status}: ${errorJson.message || errorText}`);
                    } catch (parseError) {
                        throw new Error(`HTTP ${response.status}: ${errorText}`);
                    }
                }
                
                const result = await response.json();
                console.log('Save chat history response:', result);
                
                if (result.success) {
                    console.log('Chat history saved successfully with ID:', result.id);
                } else {
                    console.error('Chat history save failed:', result.message);
                }
            } catch (e) {
                console.error('Error saving chat history:', e);
                // Hiển thị thông báo lỗi để debug
                console.error('Full error details:', {
                    message: e.message,
                    stack: e.stack
                });
            }
        }
        
        function resetForNewUpload() {
            selectedFile = null;
            // Reset chat/consult state
            currentSessionId = null;
            currentQuestions = [];
            answers = [];
            consultSessionId = null;
            currentTopDiagnosis = null;
            currentProbs = {};
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('loadingSection').style.display = 'none';
            document.getElementById('resultSection').style.display = 'none';
            document.getElementById('imageInput').value = '';
            const predictionResults = document.getElementById('predictionResults');
            if (predictionResults) predictionResults.innerHTML = '';
            
            // Reset upload area và hiển thị lại
            const uploadArea = document.getElementById('uploadArea');
            uploadArea.style.display = 'block';
            uploadArea.innerHTML = `
                <div class="upload-icon">📷</div>
                <p style="color: #667eea; font-weight: 500; margin-bottom: 0.5rem;">Nhấp để chọn ảnh hoặc kéo thả</p>
                <p style="color: #718096; font-size: 0.9rem;">Hỗ trợ: JPG, PNG, BMP, TIFF (Tối đa 10MB)</p>
            `;
        }
        
        // Đóng modal khi click bên ngoài
        window.onclick = function(event) {
            const modal = document.getElementById('uploadModal');
            if (event.target === modal) {
                closeUploadModal();
            }
        }
        
        // Drag and drop functionality
        const uploadArea = document.getElementById('uploadArea');
        
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('imageInput').files = files;
                handleFileSelect({ target: { files: files } });
            }
        });
        
        function updateProfile() {
            // Mở modal cập nhật hồ sơ
            alert('Chức năng cập nhật hồ sơ sẽ được phát triển trong tương lai.');
        }
        
        function viewReports() {
            // Chuyển đến trang báo cáo
            window.location.href = '{{ route("chat-history.index") }}';
        }
        
        function bookConsultation() {
            // Mở modal tư vấn bác sĩ
            window.open('{{ route("clinics.index") }}', '_blank');
        }
    </script>
</body>
</html>
