<?php

namespace Database\Seeders;

use App\Models\KnowledgeBase;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class SupportDataSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'order_number' => 'ORD-1001',
                'customer_name' => 'أحمد محمد',
                'customer_email' => 'ahmed@example.com',
                'customer_phone' => '01012345678',
                'status' => 'late',
                'total_amount' => 1250.00,
                'notes' => 'تأخير في الشحن بسبب ضغط شركة التوصيل',
                'expected_delivery_at' => now()->subDays(2),
            ],
            [
                'order_number' => 'ORD-1002',
                'customer_name' => 'سارة علي',
                'customer_email' => 'sara@example.com',
                'customer_phone' => '01198765432',
                'status' => 'shipped',
                'total_amount' => 840.50,
                'notes' => 'خرج مع المندوب للتوصيل',
                'expected_delivery_at' => now()->addDay(),
            ],
            [
                'order_number' => 'ORD-1003',
                'customer_name' => 'محمود حسن',
                'customer_email' => 'mahmoud@example.com',
                'customer_phone' => '01234567890',
                'status' => 'delivered',
                'total_amount' => 499.00,
                'notes' => 'تم التسليم بنجاح',
                'expected_delivery_at' => now()->subDays(5),
            ],
            [
                'order_number' => 'ORD-1004',
                'customer_name' => 'نور إبراهيم',
                'customer_email' => 'nour@example.com',
                'customer_phone' => '01511223344',
                'status' => 'processing',
                'total_amount' => 2100.00,
                'notes' => 'جاري التجهيز في المخزن',
                'expected_delivery_at' => now()->addDays(3),
            ],
        ];

        foreach ($orders as $data) {
            Order::updateOrCreate(['order_number' => $data['order_number']], $data);
        }

        $lateOrder = Order::where('order_number', 'ORD-1001')->first();

        if ($lateOrder) {
            Ticket::updateOrCreate(
                ['ticket_number' => 'TKT-1001'],
                [
                    'order_id' => $lateOrder->id,
                    'subject' => 'تأخر توصيل الطلب ORD-1001',
                    'description' => 'الطلب تجاوز موعد التسليم المتوقع بيومين ويحتاج متابعة عاجلة مع شركة الشحن.',
                    'status' => 'open',
                    'priority' => 'high',
                ]
            );
        }

        $articles = [
            [
                'title' => 'سياسة الشحن ومواعيد التوصيل',
                'category' => 'shipping',
                'content' => 'يتم توصيل الطلبات خلال 2 إلى 4 أيام عمل داخل القاهرة والجيزة، ومن 3 إلى 6 أيام عمل لباقي المحافظات. في حال تأخر الطلب عن الموعد المتوقع يمكن فتح تذكرة دعم للمتابعة الفورية.',
                'keywords' => 'شحن,توصيل,تأخير,موعد,shipping,late,delivery',
                'is_active' => true,
            ],
            [
                'title' => 'سياسة الاسترجاع والاستبدال',
                'category' => 'returns',
                'content' => 'يمكن استرجاع أو استبدال المنتجات خلال 14 يوماً من تاريخ الاستلام بشرط أن يكون المنتج بحالته الأصلية وبكامل ملحقاته.',
                'keywords' => 'استرجاع,استبدال,مرتجع,return,refund,exchange',
                'is_active' => true,
            ],
            [
                'title' => 'طرق الدفع المتاحة',
                'category' => 'payments',
                'content' => 'نوفر الدفع عند الاستلام، والبطاقات البنكية (Visa / Mastercard)، والمحافظ الإلكترونية.',
                'keywords' => 'دفع,فيزا,كاش,محفظة,payment,visa,cod',
                'is_active' => true,
            ],
            [
                'title' => 'كيفية تتبع حالة الطلب',
                'category' => 'orders',
                'content' => 'يمكنك معرفة حالة طلبك بإرسال رقم الطلب بصيغة ORD-XXXX (مثل ORD-1001) وسنقوم بالتحقق من حالته فوراً.',
                'keywords' => 'تتبع,حالة,طلب,order,status,track',
                'is_active' => true,
            ],
        ];

        foreach ($articles as $article) {
            KnowledgeBase::updateOrCreate(['title' => $article['title']], $article);
        }
    }
}
