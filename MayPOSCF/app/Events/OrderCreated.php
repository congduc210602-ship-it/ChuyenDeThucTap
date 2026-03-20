<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class OrderCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        // Load sẵn thông tin cần thiết để gửi sang Kitchen
        $this->order = $order->load(['details.product', 'table']);
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('kitchen-channel'), // Kênh riêng cho Bếp
        ];
    }

    public function broadcastAs()
    {
        return 'new.order';
    }
}