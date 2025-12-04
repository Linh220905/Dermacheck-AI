<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Tư vấn bác sĩ</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
		.page-wrap { max-width: 1000px; margin: 24px auto; }
		.card { border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
		.card-header { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; border-radius: 16px 16px 0 0 !important; }
		.badge-city { background: #e0e7ff; color: #4338ca; }
	</style>
</head>
<body>
	<div class="container page-wrap">
		<div class="card mb-4">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h4 class="mb-0">👨‍⚕️ Tư vấn bác sĩ</h4>
				<div>
					<a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
						<i class="fas fa-home"></i> Trang chủ
					</a>
				</div>
			</div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="row g-2 align-items-end mb-2">
                        <div class="col-md-6">
                            <label class="form-label">Lọc nhanh theo tỉnh/thành</label>
                            <select id="provinceSelect" class="form-select">
                                <option value="">-- Chọn tỉnh/thành --</option>
                                <option value="Hà Nội">Hà Nội</option>
                                <option value="Hồ Chí Minh">Hồ Chí Minh</option>
                                <option value="Đà Nẵng">Đà Nẵng</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" onclick="filterByProvince()">Lọc</button>
                        </div>
                    </div>
                </div>
                <div class="alert alert-info" role="alert">Hãy chọn tỉnh/thành để xem các phòng khám trong hệ thống.</div>
			</div>
		</div>

        <div class="card {{ isset($clinics) && $clinics->count() ? '' : 'd-none' }}" id="systemClinicsCard">
            <div class="card-header">
                Danh sách phòng khám (từ hệ thống)
            </div>
            <div class="card-body">
                <div class="row g-3" id="systemClinics">
                    @if(isset($clinics) && $clinics->count())
                        @foreach($clinics as $clinic)
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="fw-bold">{{ $clinic->name }}</div>
                                    @if($clinic->city)
                                        <div class="mb-1"><span class="badge bg-secondary">{{ $clinic->city }}@if($clinic->district), {{ $clinic->district }}@endif</span></div>
                                    @endif
                                    @if($clinic->hotline)
                                        <div>SĐT: <a href="tel:{{ $clinic->hotline }}">{{ $clinic->hotline }}</a></div>
                                    @endif
                                    @if($clinic->address)
                                        <div>Đ/c: {{ $clinic->address }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div id="emptyMsg" class="text-muted" style="display:none;">Không tìm thấy phòng khám phù hợp.</div>
            </div>
        </div>
	</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function renderClinics(list) {
    const container = document.getElementById('systemClinics');
    const card = document.getElementById('systemClinicsCard');
    const empty = document.getElementById('emptyMsg');
    container.innerHTML = '';
    if (!list || !list.length) {
        empty.style.display = 'block';
        card.style.display = 'block';
        return;
    }
    empty.style.display = 'none';
    card.style.display = 'block';
    list.forEach(c => {
        const col = document.createElement('div');
        col.className = 'col-md-6';
        col.innerHTML = `
            <div class="border rounded p-3 h-100">
                <div class="fw-bold">${c.name || ''}</div>
                ${(c.city ? `<div class=\"mb-1\"><span class=\"badge bg-secondary\">${c.city}${c.district ? ', ' + c.district : ''}</span></div>` : '')}
                ${(c.hotline ? `SĐT: <a href=\"tel:${c.hotline}\">${c.hotline}</a><br/>` : '')}
                ${(c.address ? `Đ/c: ${c.address}` : '')}
            </div>`;
        container.appendChild(col);
    });
}

async function filterByProvince() {
    const sel = document.getElementById('provinceSelect');
    const chosen = sel.value;
    if (!chosen) { renderClinics([]); return; }
    const params = new URLSearchParams({ city: chosen });
    const res = await fetch(`{{ route('clinics.search', [], false) }}?${params.toString()}`);
    const data = await res.json();
    // Chỉ hiển thị khi có dữ liệu trong DB
    if (data && data.success && Array.isArray(data.clinics) && data.clinics.length) {
        renderClinics(data.clinics);
    } else {
        renderClinics([]);
    }
}

// chỉ lọc theo tỉnh/thành
</script>
</body>
</html>


