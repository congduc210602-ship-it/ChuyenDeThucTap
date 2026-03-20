<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\OrderDetail;

class OrderItemUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $item;

    public function __construct(OrderDetail $item)
    {
        // Load thêm thông tin sản phẩm để App hiển thị tên
        $this->item = $item->load('product');
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('pos-channel'),
        ];
    }

    public function broadcastAs()
    {
        return 'order.item.updated';
    }
}
