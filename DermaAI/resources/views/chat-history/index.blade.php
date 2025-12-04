<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử Chat - DermaCheck AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-history"></i> Lịch sử Chat
                        </h4>
                        <div>
                            <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-home"></i> Trang chủ
                            </a>
                            <a href="{{ route('chat-history.sessions') }}" class="btn btn-info btn-sm">
                                <i class="fas fa-list"></i> Xem theo phiên
                            </a>
                            <button onclick="clearAllHistory()" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Xóa tất cả
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($chatHistory->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Thời gian</th>
                                            <th>Loại chat</th>
                                            <th>Chẩn đoán</th>
                                            <th>Câu hỏi</th>
                                            <th>Trả lời</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($chatHistory as $chat)
                                        <tr>
                                            <td>{{ $chat->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($chat->chat_type == 'consultation')
                                                    <span class="badge bg-primary">Tư vấn</span>
                                                @else
                                                    <span class="badge bg-success">Chẩn đoán</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($chat->diagnosis)
                                                    <span class="text-primary">{{ $chat->diagnosis }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $chat->user_message }}">
                                                    {{ $chat->user_message }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $chat->assistant_response }}">
                                                    {{ $chat->assistant_response }}
                                                </div>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" onclick="viewChatDetail('{{ $chat->user_message }}', '{{ $chat->assistant_response }}')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="d-flex justify-content-center mt-3">
                                {{ $chatHistory->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Chưa có lịch sử chat</h5>
                                <p class="text-muted">Bắt đầu chat với DermaCheck AI để xem lịch sử ở đây.</p>
                                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Bắt đầu chat
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Detail Modal -->
    <div class="modal fade" id="chatDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chi tiết Chat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <strong>Câu hỏi:</strong>
                        <div id="userMessage" class="mt-2 p-3 bg-light rounded"></div>
                    </div>
                    <div>
                        <strong>Trả lời:</strong>
                        <div id="assistantResponse" class="mt-2 p-3 bg-primary text-white rounded"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewChatDetail(userMessage, assistantResponse) {
            document.getElementById('userMessage').textContent = userMessage;
            document.getElementById('assistantResponse').textContent = assistantResponse;
            new bootstrap.Modal(document.getElementById('chatDetailModal')).show();
        }

        function clearAllHistory() {
            if (confirm('Bạn có chắc chắn muốn xóa tất cả lịch sử chat? Hành động này không thể hoàn tác.')) {
                fetch('{{ route("chat-history.clear-all") }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(() => {
                    window.location.reload();
                });
            }
        }
    </script>
</body>
</html>
