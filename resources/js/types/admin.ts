

export type OrderStatus = 'pending' | 'processing' | 'shipped' | 'delivered' | 'cancelled';
export type TicketStatus = 'open' | 'in_progress' | 'resolved' | 'closed';
export type TicketPriority = 'low' | 'medium' | 'high' | 'urgent';

export interface Order {
    id: number;
    order_number: string;
    user_id: number | null;
    customer_name: string;
    customer_email: string | null;
    customer_phone: string | null;
    status: OrderStatus; // ربطناه بالـ Union Type فوق
    total_amount: string | number; // decimal:2 في Laravel بتيجي string في JSON
    notes: string | null;
    expected_delivery_at: string | null;
    created_at: string;
    updated_at: string;
    tickets_count?: number; // اختيارية (?) لما نعمل withCount('tickets')
}
export interface Ticket {
    id: number;
    ticket_number: string;
    order_id: number | null;
    user_id: number | null;
    subject: string;
    description: string;
    status: TicketStatus;
    priority: TicketPriority;
    resolved_at: string | null;
    created_at: string;
    updated_at: string;
    order?: Pick<Order, 'id' | 'order_number' | 'customer_name'> | null;
}
export interface BotStep {
    tool?: string;
    input?: unknown;
    output?: unknown;
    [key: string]: unknown;
}
export interface BotLog {
    id: number;
    question: string;
    answer: string;
    steps: BotStep[] | null; // مصفوفة من BotStep (مش JSON)
    response_time_ms: number | null;
    created_at: string;
    updated_at: string;
}


export interface DashboardStats {
    total_orders: number;
    pending_orders: number;
    open_tickets: number;
    total_bot_logs: number;
    avg_response_time_ms: number;
}

// 7. Generic Interface للـ Pagination بتاع Laravel
export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface PaginatedResponse<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    links: PaginationLink[];
}