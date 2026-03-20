@extends('admin.layout') @section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">✅ Duyệt Ca Đăng Ký</h1>
        <a href="{{ url('/admin/attendance/schedule') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-calendar-alt"></i> Xem Lịch Làm Việc
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Danh sách Ca Chờ Duyệt</h6>
        </div>
        <div class="card-body">
            @if(count($pendingShifts) > 0)
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Ngày làm</th>
                            <th>Ca làm việc</th>
                            <th>Nhân viên</th>
                            <th>Ngày đăng ký</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingShifts as $item)
                        <tr>
                            <td class="font-weight-bold">
                                {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }} 
                                <small class="text-muted">({{ \Carbon\Carbon::parse($item->date)->locale('vi')->dayName }})</small>
                            </td>
                            <td>
                                <span class="badge badge-info p-2">{{ $item->shift->name }}</span>
                                <br><small>{{ substr($item->shift->start_time, 0, 5) }} - {{ substr($item->shift->end_time, 0, 5) }}</small>
                            </td>
                            <td>
                                <strong>{{ $item->user->name }}</strong>
                                <br><small>{{ $item->user->email }}</small>
                            </td>
                            <td>{{ $item->created_at->format('H:i d/m') }}</td>
                            <td class="text-center">
                                <form action="{{ url('/admin/attendance/approve/' . $item->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Xác nhận DUYỆT ca này?')">
                                        <i class="fas fa-check"></i> Duyệt
                                    </button>
                                </form>

                                <form action="{{ url('/admin/attendance/reject/' . $item->id) }}" method="POST" style="display:inline-block; margin-left: 5px;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xác nhận TỪ CHỐI ca này?')">
                                        <i class="fas fa-times"></i> Từ chối
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-check-circle fa-3x text-gray-300 mb-3"></i>
                <p class="text-gray-500 mb-0">Không có ca nào chờ duyệt.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection