@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold"><i class="fas fa-calendar-alt me-2"></i> Lịch Làm Việc</h2>
        
        <form action="{{ route('admin.attendance.schedule') }}" method="GET" class="d-flex gap-2">
            <select name="month" class="form-select">
                @for($m=1; $m<=12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                @endfor
            </select>
            <select name="year" class="form-select">
                @for($y=date('Y')-1; $y<=date('Y')+1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-primary">Xem</button>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if(count($calendarData) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 150px;">Ngày</th>
                                <th>Ca Sáng (07:00 - 12:00)</th>
                                <th>Ca Chiều (12:00 - 17:00)</th>
                                <th>Ca Tối (17:00 - 22:00)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($calendarData as $date => $shifts)
                                <tr>
                                    <td class="fw-bold text-center">
                                        {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}<br>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($date)->format('l') }}</small>
                                    </td>
                                    
                                    {{-- Loop qua 3 ca cứng (Sáng, Chiều, Tối) --}}
                                    @foreach(['Ca Sáng', 'Ca Chiều', 'Ca Tối'] as $shiftName)
                                        @php
                                            $shiftInfo = $shifts->firstWhere('shift_name', $shiftName);
                                        @endphp
                                        <td>
                                            @if($shiftInfo)
                                                <div class="badge bg-success p-2 w-100">
                                                    <i class="fas fa-user me-1"></i> {{ $shiftInfo['staff_name'] }}
                                                </div>
                                            @else
                                                <div class="text-center text-muted small py-2 bg-light rounded">
                                                    - Trống -
                                                </div>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-times fa-3x mb-3"></i><br>
                    Chưa có lịch làm việc nào trong tháng này.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection