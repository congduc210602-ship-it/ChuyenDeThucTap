<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Meta cho Pusher --}}
    <meta name="pusher-key" content="{{ env('PUSHER_APP_KEY') }}">
    <meta name="pusher-cluster" content="{{ env('PUSHER_APP_CLUSTER') }}">

    <title>KDS - Màn Hình Bếp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.15.3/echo.iife.js"></script>

    <style>
        /* --- BẢNG MÀU ĐỒNG BỘ VỚI STAFF APP --- */
        :root {
            --bg-app: #F5F7FA;
            --primary-dark: #2C3E50;
            --accent-orange: #D35400;
            --btn-green: #27AE60;
            --note-blue: #3498DB;
            --text-gray: #7F8C8D;
            --card-bg: #FFFFFF;
            --danger-red: #E74C3C;
            --border-radius: 10px;
        }

        body {
            background-color: var(--bg-app);
            color: var(--primary-dark);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding-bottom: 80px;
            /* Chừa chỗ cho widget nếu màn hình nhỏ */
        }

        /* --- HEADER --- */
        .kds-header {
            background-color: var(--card-bg);
            padding: 15px 30px;
            border-bottom: 1px solid #E0E0E0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand-title {
            font-weight: 800;
            color: var(--primary-dark);
            font-size: 1.6rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .clock {
            font-weight: 700;
            color: var(--card-bg);
            background-color: var(--primary-dark);
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 1.1rem;
        }

        /* --- TICKET CARD --- */
        .ticket {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.08);
            border: 1px solid #EEEEEE;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .ticket:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .ticket-header {
            padding: 12px 15px;
            background-color: var(--primary-dark);
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .ticket-id {
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
        }

        .ticket-time {
            font-size: 0.85rem;
            color: #BDC3C7;
            font-style: italic;
        }

        /* --- BADGE TRẠNG THÁI --- */
        .badge-pos {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-table {
            background-color: #3498DB;
            color: white;
        }

        .badge-takeaway {
            background-color: #8E44AD;
            color: white;
        }

        /* --- TICKET BODY --- */
        .ticket-body {
            padding: 10px 15px;
            flex-grow: 1;
        }

        .item-row {
            padding: 10px 0;
            border-bottom: 1px dashed #EEEEEE;
            display: flex;
            align-items: flex-start;
        }

        .item-row:last-child {
            border-bottom: none;
        }

        /* CHECKBOX */
        .custom-checkbox {
            appearance: none;
            width: 22px;
            height: 22px;
            border: 2px solid #BDC3C7;
            border-radius: 6px;
            margin-right: 12px;
            margin-top: 2px;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            transition: all 0.2s;
        }

        .custom-checkbox:checked {
            background-color: var(--btn-green);
            border-color: var(--btn-green);
        }

        .custom-checkbox:checked::after {
            content: '✓';
            color: white;
            font-size: 14px;
            font-weight: bold;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* ITEM INFO */
        .item-qty {
            font-weight: 800;
            color: var(--accent-orange);
            margin-right: 6px;
            font-size: 1.1rem;
        }

        .item-name {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 1rem;
            line-height: 1.3;
        }

        .item-size {
            font-size: 0.85rem;
            color: var(--text-gray);
            font-weight: 600;
        }

        .item-meta {
            font-size: 0.85rem;
            color: var(--text-gray);
            margin-top: 3px;
            padding-left: 2px;
        }

        .options-tag {
            display: inline-block;
            font-size: 0.75rem;
            color: var(--note-blue);
            font-weight: 600;
            font-style: italic;
            margin-top: 2px;
        }

        /* COMPLETED STATE */
        .item-completed .item-name,
        .item-completed .item-qty,
        .item-completed .item-meta,
        .item-completed .options-tag {
            text-decoration: line-through;
            opacity: 0.4;
            color: #95A5A6 !important;
        }

        /* --- FOOTER & BUTTON --- */
        .ticket-footer {
            padding: 15px;
            background-color: #FAFAFA;
            border-top: 1px solid #EEEEEE;
        }

        .btn-finish {
            width: 100%;
            padding: 12px;
            background-color: var(--btn-green);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(39, 174, 96, 0.3);
        }

        .btn-finish:hover {
            background-color: #219150;
            transform: translateY(-1px);
        }

        .btn-finish:disabled {
            background-color: #BDC3C7;
            box-shadow: none;
            cursor: not-allowed;
        }

        /* --- ANIMATION --- */
        .new-order-animation {
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ticket.new-ticket {
            border: 2px solid var(--accent-orange);
        }

        /* ---------------------------------------------------- */
        /* --- CSS MỚI: WIDGET BÀN CÓ KHÁCH (Góc Phải Dưới) --- */
        /* ---------------------------------------------------- */
        .active-tables-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 300px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            overflow: hidden;
            border: 1px solid #E0E0E0;
            display: flex;
            flex-direction: column;
            max-height: 400px;
            /* Giới hạn chiều cao */
        }

        .widget-header {
            background-color: var(--primary-dark);
            color: white;
            padding: 10px 15px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .widget-body {
            padding: 15px;
            overflow-y: auto;
            /* Cuộn nếu danh sách dài */
            background-color: #FAFAFA;
        }

        .table-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .mini-table-card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .mini-table-card.active {
            background-color: #E8F6F3;
            /* Xanh nhạt */
            border-color: var(--btn-green);
            color: var(--btn-green);
        }

        .mini-table-card i {
            margin-right: 6px;
        }

        /* Nút thu nhỏ widget */
        .toggle-icon {
            transition: transform 0.3s;
        }

        .widget-collapsed .widget-body {
            display: none;
        }

        .widget-collapsed .toggle-icon {
            transform: rotate(180deg);
        }
    </style>
</head>

<body>

    <div class="kds-header">
        <div class="d-flex align-items-center">
            <i class="fas fa-layer-group fa-2x me-3" style="color: var(--primary-dark);"></i>
            <div>
                <div class="brand-title">BẾP & PHA CHẾ</div>
                <small style="color: var(--text-gray); font-weight: 600;">Danh sách đơn hàng chờ xử lý</small>
            </div>
        </div>
        <div class="clock" id="clock">--:--:--</div>
    </div>

    <div class="container-fluid px-4 py-4">
        <div class="row g-4" id="order-list">
            @foreach($orders as $order)
            @include('kitchen_item', ['order' => $order])
            @endforeach
        </div>
    </div>

    {{-- --------------------------------------------- --}}
    {{-- WIDGET HIỂN THỊ BÀN ĐANG CÓ KHÁCH (GÓC PHẢI) --}}
    {{-- --------------------------------------------- --}}
    <div class="active-tables-widget" id="tableWidget">
        <div class="widget-header" onclick="toggleWidget()">
            <span><i class="fas fa-users me-2"></i>Bàn đang phục vụ</span>
            <i class="fas fa-chevron-down toggle-icon"></i>
        </div>
        <div class="widget-body">
            @if(isset($activeTables) && $activeTables->count() > 0)
            <div class="table-grid">
                @foreach($activeTables as $table)
                <div class="mini-table-card active">
                    <i class="fas fa-chair"></i> {{ $table->name }}
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center text-muted py-3">
                <i class="fas fa-store-slash mb-2"></i><br>
                Hiện không có khách dùng tại chỗ
            </div>
            @endif
        </div>
    </div>

    <audio id="notifSound" src="{{ asset('sounds/codonne.mp3') }}"></audio>

    <script>
        // --- 1. ĐỒNG HỒ ---
        setInterval(() => {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString('vi-VN');
        }, 1000);

        // --- 2. CẤU HÌNH PUSHER ---
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: document.querySelector('meta[name="pusher-key"]').content,
            cluster: document.querySelector('meta[name="pusher-cluster"]').content,
            forceTLS: true
        });

        // ============================================================
        // 🆕 HÀM CẬP NHẬT WIDGET BÀN (THÊM MỚI ĐOẠN NÀY)
        // ============================================================
        function refreshActiveTables() {
            fetch('/api/kitchen/active-tables')
                .then(response => response.json())
                .then(tables => {
                    const widgetBody = document.querySelector('#tableWidget .widget-body');

                    if (tables.length === 0) {
                        widgetBody.innerHTML = `
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-store-slash mb-2"></i><br>
                                Hiện không có khách tại chỗ
                            </div>`;
                    } else {
                        let html = '<div class="table-grid">';
                        tables.forEach(table => {
                            html += `
                                <div class="mini-table-card active">
                                    <i class="fas fa-chair"></i> ${table.name}
                                </div>
                            `;
                        });
                        html += '</div>';
                        widgetBody.innerHTML = html;
                    }
                })
                .catch(err => console.error('Lỗi cập nhật bàn:', err));
        }

        // ⏱️ Tự động cập nhật danh sách bàn mỗi 5 giây (Để phát hiện khi Staff dọn bàn)
        setInterval(refreshActiveTables, 5000);

        // --- 3. LẮNG NGHE ĐƠN MỚI ---
        window.Echo.channel('kitchen-channel').listen('.new.order', (e) => {
            console.log("🔥 Đơn mới:", e.order);

            const audio = document.getElementById('notifSound');
            audio.currentTime = 0;
            audio.play().catch(err => console.log("Chặn autoplay:", err));

            const newTicketHtml = buildTicketHtml(e.order);
            const list = document.getElementById('order-list');
            list.insertAdjacentHTML('afterbegin', newTicketHtml);

            // 🆕 KHI CÓ ĐƠN MỚI -> CẬP NHẬT LUÔN DANH SÁCH BÀN
            refreshActiveTables(); 
        });

        // --- 4. HÀM CHECK MÓN ---
        function finishItem(checkbox, detailId, orderId) {
            if (!checkbox.checked) return;

            const row = checkbox.closest('.item-row');
            row.classList.add('item-completed');
            checkbox.disabled = true;

            fetch(`/api/order-details/${detailId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        status: 'completed'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (data.is_order_completed) {
                            removeTicket(orderId);
                        }
                    } else {
                        alert('Lỗi cập nhật!');
                        checkbox.checked = false;
                        checkbox.disabled = false;
                        row.classList.remove('item-completed');
                    }
                })
                .catch(err => console.error("API Error:", err));
        }

        // --- 5. HÀM XONG CẢ ĐƠN ---
        function finishOrder(btn, orderId) {
            if (!confirm('Xác nhận hoàn thành đơn này?')) return;

            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Đang xử lý...';
            btn.disabled = true;

            fetch(`/api/orders/${orderId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        status: 'completed'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        removeTicket(orderId);
                    } else {
                        alert("Lỗi: " + data.message);
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }
                });
        }

        // Hàm xóa ticket và effect
        function removeTicket(orderId) {
            const wrapper = document.getElementById(`ticket-wrapper-${orderId}`);
            if (wrapper) {
                const ticket = wrapper.querySelector('.ticket');
                ticket.style.opacity = '0';
                ticket.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    wrapper.remove();
                }, 300);
            }
        }

        // --- 6. HÀM TOGGLE WIDGET BÀN ---
        function toggleWidget() {
            const widget = document.getElementById('tableWidget');
            widget.classList.toggle('widget-collapsed');
        }

        // --- 7. RENDER HTML (Giữ nguyên logic cũ của bạn) ---
        function buildTicketHtml(order) {
            let itemsHtml = '';
            order.details.forEach(detail => {
                let toppings = [];
                let opts = {};
                try {
                    toppings = typeof detail.toppings === 'string' ? JSON.parse(detail.toppings) : detail.toppings;
                } catch (e) {}
                try {
                    opts = typeof detail.options === 'string' ? JSON.parse(detail.options) : detail.options;
                } catch (e) {}

                let toppingText = toppings.map(t => t.name).join(', ');
                let isCompleted = detail.status === 'completed';
                let rowClass = isCompleted ? 'item-row item-completed' : 'item-row';
                let checkAttr = isCompleted ? 'checked disabled' : '';
                let sugar = opts.sugar || '100%';
                let ice = opts.ice || '100%';
                let noteHtml = (sugar !== '100%' || ice !== '100%') ?
                    `<span class="options-tag"><i class="fas fa-cube me-1"></i>Đường ${sugar} - Đá ${ice}</span>` : '';

                itemsHtml += `
                    <div class="${rowClass}">
                        <input type="checkbox" class="custom-checkbox" ${checkAttr} onclick="finishItem(this, ${detail.id}, ${order.id})">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center">
                                <span class="item-qty">${detail.quantity}</span>
                                <span class="item-name">${detail.product ? detail.product.name : 'Món đã xóa'}</span>
                                ${detail.size ? `<span class="item-size ms-1">(${detail.size})</span>` : ''}
                            </div>
                            ${toppingText ? `<div class="item-meta">+ ${toppingText}</div>` : ''}
                            ${noteHtml}
                        </div>
                    </div>`;
            });

            let tableBadge = order.table ?
                `<span class="badge-pos badge-table"><i class="fas fa-chair me-1"></i>Bàn ${order.table.name}</span>` :
                `<span class="badge-pos badge-takeaway"><i class="fas fa-shopping-bag me-1"></i>Mang về</span>`;

            let time = new Date(order.created_at).toLocaleTimeString('vi-VN', {
                hour: '2-digit',
                minute: '2-digit'
            });

            return `
                <div class="col-xl-3 col-lg-4 col-md-6 new-order-animation" id="ticket-wrapper-${order.id}">
                    <div class="ticket new-ticket">
                        <div class="ticket-header">
                            <div><span class="ticket-id">#${order.invoice_code.substr(-4)}</span></div>
                            <div class="text-end"><span class="ticket-time">${time}</span></div>
                        </div>
                        <div class="ticket-body">
                            <div class="mb-2">${tableBadge}</div>
                            ${itemsHtml}
                        </div>
                        <div class="ticket-footer">
                            <button class="btn-finish" onclick="finishOrder(this, ${order.id})">HOÀN TẤT</button>
                        </div>
                    </div>
                </div>`;
        }
    </script>
</body>

</html>