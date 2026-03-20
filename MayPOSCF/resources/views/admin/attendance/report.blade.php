@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold"><i class="fas fa-clipboard-list me-2"></i> Báo Cáo Chấm Công</h2>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.attendance.report') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Từ ngày</label>
                    <input type="date" name="start" value="{{ $start }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Đến ngày</label>
                    <input type="date" name="end" value="{{ $end }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Nhân viên</label>
                    <select name="user_id" class="form-select">
                        <option value="">-- Tất cả --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $userId == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Lọc dữ liệu</button>
                </div>
            </form>
        </div>
        
        <div class="card-footer bg-light">
            <div class="row text-center">
                <div class="col-md-4 border-end">
                    <small class="text-muted text-uppercase fw-bold">Tổng giờ làm</small>
                    <h4 class="fw-bold text-info mb-0">{{ $summary['total_hours'] }}h</h4>
                </div>
                <div class="col-md-4 border-end">
                    <small class="text-muted text-uppercase fw-bold">Tổng lương phải trả</small>
                    <h4 class="fw-bold text-success mb-0">{{ number_format($summary['total_salary']) }}đ</h4>
                </div>
                <div class="col-md-4">
                    <small class="text-muted text-uppercase fw-bold">Nhân viên</small>
                    <h4 class="fw-bold text-dark mb-0">{{ $summary['staff_count'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Chi tiết chấm công</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ngày</th>
                        <th>Nhân viên</th>
                        <th class="text-center">Vào (In)</th>
                        <th class="text-center">Ra (Out)</th>
                        <th class="text-center">Giờ làm</th>
                        <th class="text-end">Lương (25k/h)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($record->check_in)->format('d/m/Y') }}</td>
                            <td class="fw-bold">{{ $record->user->name }}</td>
                            <td class="text-center text-primary">{{ \Carbon\Carbon::parse($record->check_in)->format('H:i') }}</td>
                            <td class="text-center text-danger">{{ \Carbon\Carbon::parse($record->check_out)->format('H:i') }}</td>
                            <td class="text-center fw-bold">{{ $record->hours_worked }}h</td>
                            <td class="text-end fw-bold text-success">{{ number_format($record->salary) }}đ</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Không có dữ liệu chấm công nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection