<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiên Chat - DermaCheck AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .card { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .card-header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-radius: 15px 15px 0 0 !important; }
        .btn-primary { background: linear-gradient(135deg, #667eea, #764ba2); border: none; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-clock"></i> Phiên Chat</h4>
                        <div>
                            <a href="{{ route('chat-history.index') }}" class="btn btn-light btn-sm"><i class="fas fa-list"></i> Tất cả lịch sử</a>
                            <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm"><i class="fas fa-home"></i> Trang chủ</a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(isset($chatSessions) && $chatSessions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Phiên</th>
                                            <th>Số tin nhắn</th>
                                            <th>Thời gian tạo</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($chatSessions as $session)
                                            <tr>
                                                <td class="text-truncate" style="max-width:350px;">{{ $session->session_id }}</td>
                                                <td>
                                                    {{ \App\Models\ChatHistory::where('session_id', $session->session_id)->count() }}
                                                </td>
                                                <td>{{ optional($session->created_at)->format('d/m/Y H:i') }}</td>
                                                <td>
                                                    <a href="{{ route('chat-history.show-session', ['sessionId' => $session->session_id]) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> Xem
                                                    </a>
                                                    <a href="{{ route('chat-history.delete-session', ['sessionId' => $session->session_id]) }}" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa phiên này?');">
                                                        <i class="fas fa-trash"></i> Xóa
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Chưa có phiên nào</h5>
                                <p class="text-muted">Bắt đầu chat để tạo phiên mới.</p>
                                <a href="{{ route('dashboard') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Bắt đầu chat</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
