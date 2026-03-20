<div class="col-md-3" id="ticket-{{ $order->id }}">
    <div class="ticket">
        <div class="ticket-header">
            @if($order->table)
            <span class="table-badge">Bàn {{ $order->table->name }}</span>
            @else
            <span class="takeaway-badge">Mang về</span>
            @endif
            <span class="fw-bold">#{{ substr($order->invoice_code, -4) }}</span>
            <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
        </div>

        <div class="ticket-body">
            @foreach($order->details as $detail)
            <div class="item-row d-flex align-items-start">
                {{-- CHECKBOX: VS Code báo đỏ dòng onclick kệ nó nhé, chạy đúng đấy! --}}
                <div class="me-2 mt-1">
                    <input class="form-check-input" type="checkbox"
                        style="transform: scale(1.3); cursor: pointer;"
                        {{ $detail->status == 'completed' ? 'checked disabled' : '' }}
                        onclick="finishItem(this, {{ $detail->id }}, {{ $order->id }})">
                </div>

                {{-- NỘI DUNG MÓN --}}
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                        <span class="item-name {{ $detail->status == 'completed' ? 'text-decoration-line-through text-success opacity-50' : '' }}">
                            {{ $detail->quantity }}x {{ $detail->product->name ?? 'Món xóa' }}
                        </span>
                        <span class="fw-bold">{{ $detail->size ? '('.$detail->size.')' : '' }}</span>
                    </div>

                    {{-- HIỂN THỊ TOPPINGS --}}
                    @php $toppings = json_decode($detail->toppings, true); @endphp
                    @if(!empty($toppings))
                    <div class="item-meta {{ $detail->status == 'completed' ? 'text-decoration-line-through opacity-50' : '' }}">
                        + {{ collect($toppings)->pluck('name')->join(', ') }}
                    </div>
                    @endif

                    {{-- HIỂN THỊ OPTIONS (Đường/Đá) --}}
                    @php $opts = json_decode($detail->options, true); @endphp
                    @if(!empty($opts) && (
                    ($opts['sugar'] ?? '100%') !== '100%' ||
                    ($opts['ice'] ?? '100%') !== '100%'
                    ))
                    <div class="small text-primary fst-italic ms-1 {{ $detail->status == 'completed' ? 'text-decoration-line-through opacity-50' : '' }}">
                        (Đường: {{ $opts['sugar'] ?? '100%' }} - Đá: {{ $opts['ice'] ?? '100%' }})
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="ticket-footer">
            {{-- Nút hoàn thành nhanh cả đơn --}}
            <button class="btn btn-outline-success w-100 btn-sm" onclick="finishOrder(this, {{ $order->id }})">
                <i class="fas fa-check-double"></i> Xong tất cả
            </button>
        </div>
    </div>
</div>