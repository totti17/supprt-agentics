<?php

namespace App\Tools;

use App\Contracts\Tool;
use App\Models\Order;

class GetOrderStatus implements Tool
{
    public function getName(): string
    {
        return 'getOrderStatus';
    }

    public function needsApproval(): bool
    {
        return false;
    }

    public function run(string $input): string
    {
        $orderNumber = strtoupper(trim($input));
        $order = Order::where('order_number', $orderNumber)->first();

        if (! $order) {
            return "لم يتم العثور على طلب برقم {$orderNumber}.";
        }

        $statusLabels = [
            'pending' => 'قيد الانتظار (PENDING)',
            'processing' => 'قيد التجهيز (PROCESSING)',
            'shipped' => 'تم الشحن (SHIPPED)',
            'delivered' => 'تم التسليم (DELIVERED)',
            'late' => 'متأخر (LATE)',
            'cancelled' => 'ملغي (CANCELLED)',
        ];

        $statusText = $statusLabels[$order->status] ?? strtoupper($order->status);
        $delivery = $order->expected_delivery_at
            ? $order->expected_delivery_at->format('Y-m-d')
            : 'غير محدد';

        $details = "حالة الطلب {$order->order_number} للعميل {$order->customer_name}: {$statusText} | الإجمالي: {$order->total_amount} | موعد التسليم المتوقع: {$delivery}";

        if ($order->notes) {
            $details .= " | ملاحظات: {$order->notes}";
        }

        return $details;
    }
}
