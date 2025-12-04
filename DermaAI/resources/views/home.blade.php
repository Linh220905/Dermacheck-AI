<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DermaCheck AI - Trang chủ</title>
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .hero-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 60px 40px;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            color: #718096;
            margin-bottom: 40px;
            max-width: 600px;
            line-height: 1.6;
        }
        
        .images-container {
            display: flex;
            gap: 40px;
            margin-bottom: 50px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .image-card {
            flex: 1;
            min-width: 300px;
            max-width: 400px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .image-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .image-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .image-card-content {
            padding: 20px;
        }
        
        .image-card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }
        
        .image-card-description {
            color: #718096;
            line-height: 1.5;
        }
        
        .start-button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 18px 40px;
            font-size: 1.25rem;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        .start-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }
        
        .auth-links {
            margin-top: 20px;
            text-align: center;
        }
        
        .login-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.3s ease;
            padding: 10px 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 25px;
            display: inline-block;
        }
        
        .login-link:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-1px);
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
            padding: 0 40px 60px;
        }
        
        .feature {
            text-align: center;
            padding: 30px 20px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.5rem;
        }
        
        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }
        
        .feature-description {
            color: #718096;
            line-height: 1.5;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .images-container {
                flex-direction: column;
                align-items: center;
            }
            
            .image-card {
                min-width: 280px;
            }
            
            .hero-section {
                padding: 40px 20px;
            }
            
            .features {
                padding: 0 20px 40px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero-section">
            <h1 class="hero-title">DermaCheck AI</h1>
            <p class="hero-subtitle">
                Ứng dụng AI tiên tiến trong chẩn đoán và điều trị các bệnh về da. 
                Sử dụng công nghệ trí tuệ nhân tạo để mang lại kết quả chính xác và nhanh chóng.
            </p>
            
            <div class="images-container">
                <div class="image-card">
                    <img src="{{ asset('images/backgorund.jpg') }}" alt="AI Dermatology Background">
                    <div class="image-card-content">
                        <h3 class="image-card-title">Công nghệ AI tiên tiến</h3>
                        <p class="image-card-description">
                            Sử dụng các thuật toán AI hiện đại để phân tích và chẩn đoán các vấn đề về da một cách chính xác.
                        </p>
                    </div>
                </div>
                
                <div class="image-card">
                    <img src="{{ asset('images/text.png') }}" alt="Dermatology Analysis">
                    <div class="image-card-content">
                        <h3 class="image-card-title">Phân tích chuyên sâu</h3>
                        <p class="image-card-description">
                            Cung cấp báo cáo chi tiết và khuyến nghị điều trị dựa trên kết quả phân tích AI.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Modified: Start button goes directly to dashboard -->
            <a href="{{ route('dashboard') }}" class="start-button">
                Bắt đầu ngay
            </a>
            
            <div class="auth-links">
                <a href="{{ route('login') }}" class="login-link">Đã có tài khoản? Đăng nhập</a>
                <span style="margin: 0 10px;">|</span>
                <a href="{{ route('register') }}" class="login-link">Đăng ký tài khoản</a>
            </div>
        </div>
        
        <div class="features">
            <div class="feature">
                <div class="feature-icon">🔬</div>
                <h3 class="feature-title">Chẩn đoán chính xác</h3>
                <p class="feature-description">
                    Độ chính xác cao trong việc nhận diện và phân loại các bệnh về da
                </p>
            </div>
            
            <div class="feature">
                <div class="feature-icon">⚡</div>
                <h3 class="feature-title">Kết quả nhanh chóng</h3>
                <p class="feature-description">
                    Nhận kết quả phân tích trong vòng vài giây với công nghệ AI tối ưu
                </p>
            </div>
            
            <div class="feature">
                <div class="feature-icon">📱</div>
                <h3 class="feature-title">Dễ sử dụng</h3>
                <p class="feature-description">
                    Giao diện thân thiện, dễ dàng sử dụng trên mọi thiết bị
                </p>
            </div>
            
            <div class="feature">
                <div class="feature-icon">🔒</div>
                <h3 class="feature-title">Bảo mật cao</h3>
                <p class="feature-description">
                    Thông tin cá nhân và dữ liệu y tế được bảo vệ an toàn
                </p>
            </div>
        </div>
    </div>
</body>
</html>
