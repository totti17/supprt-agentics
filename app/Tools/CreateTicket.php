<?php

namespace App\Tools;

use App\Contracts\Tool;
use App\Models\Order;
use App\Models\Ticket;

class CreateTicket implements Tool
{
    public function getName(): string
    {
        return 'createTicket';
    }

    public function needsApproval(): bool
    {
        return true;
    }

    public function run(string $input): string
    {
        $orderNumber = strtoupper(trim($input));
        $order = Order::where('order_number', $orderNumber)->first();

        if (! $order) {
            return "تعذر إنشاء التذكرة: الطلب رقم {$orderNumber} غير موجود.";
        }

        $existing = Ticket::where('order_id', $order->id)
            ->whereIn('status', ['open', 'in_progress'])
            ->first();

        if ($existing) {
            return "توجد تذكرة مفتوحة بالفعل للطلب {$orderNumber} برقم {$existing->ticket_number} (الحالة: {$existing->status}).";
        }

        $nextNumber = (Ticket::max('id') ?? 0) + 1001;
        $ticketNumber = 'TKT-'.$nextNumber;

        while (Ticket::where('ticket_number', $ticketNumber)->exists()) {
            $nextNumber++;
            $ticketNumber = 'TKT-'.$nextNumber;
        }

        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'subject' => "متابعة الطلب {$order->order_number}",
            'description' => "تم إنشاء تذكرة دعم تلقائياً للطلب {$order->order_number} (الحالة الحالية: {$order->status}).",
            'status' => 'open',
            'priority' => $order->status === 'late' ? 'high' : 'medium',
        ]);

        return "تم إنشاء تذكرة دعم بنجاح برقم {$ticket->ticket_number} للطلب {$order->order_number} (الأولوية: {$ticket->priority}).";
    }
}
