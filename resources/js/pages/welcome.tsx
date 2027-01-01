import { Head, useForm } from '@inertiajs/react';
import {
    BookOpen,
    Brain,
    CheckCircle2,
    Eye,
    LoaderCircle,
    MessageSquareText,
    PackageSearch,
    Send,
    Sparkles,
    Ticket,
    Wrench,
} from 'lucide-react';
import { FormEventHandler } from 'react';

type AskForm = {
    question: string;
};

type AgentStep = {
    step: number;
    phase: 'think' | 'act' | 'observe' | 'respond';
    tool?: string | null;
    summary: string;
};

type AvailableTool = {
    name: string;
    label: string;
    description: string;
};

interface WelcomeProps {
    lastQuestion?: string | null;
    answer?: string | null;
    steps?: AgentStep[];
    availableTools?: AvailableTool[];
}

const SUGGESTIONS = [
    'ما هي سياسة الاسترجاع؟',
    'ما حالة الطلب ORD-1002؟',
    'افحص حالة الطلب ORD-1001 وافتح تذكرة لو متأخر',
];

const TOOL_ICONS: Record<string, typeof Wrench> = {
    getOrderStatus: PackageSearch,
    createTicket: Ticket,
    searchKnowledgeBase: BookOpen,
};

const PHASE_CONFIG: Record<
    AgentStep['phase'],
    {
        label: string;
        badgeClass: string;
        icon: typeof Brain;
    }
> = {
    think: {
        label: 'Think',
        badgeClass: 'bg-violet-500/10 text-violet-700 ring-violet-500/20 dark:text-violet-300',
        icon: Brain,
    },
    act: {
        label: 'Act',
        badgeClass: 'bg-amber-500/10 text-amber-700 ring-amber-500/20 dark:text-amber-300',
        icon: Wrench,
    },
    observe: {
        label: 'Observe',
        badgeClass: 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20 dark:text-emerald-300',
        icon: Eye,
    },
    respond: {
        label: 'Respond',
        badgeClass: 'bg-blue-500/10 text-blue-700 ring-blue-500/20 dark:text-blue-300',
        icon: MessageSquareText,
    },
};

export default function Welcome({
    lastQuestion,
    answer,
    steps = [],
    availableTools = [],
}: WelcomeProps) {
    const { data, setData, post, processing, errors, reset } = useForm<AskForm>({
        question: '',
    });

    const usedTools = new Set(steps.map((s) => s.tool).filter(Boolean));

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        if (!data.question.trim() || processing) return;

        post(route('ask'), {
            preserveScroll: true,
            onSuccess: () => reset('question'),
        });
    };

    const pickSuggestion = (text: string) => {
        setData('question', text);
    };

    return (
        <>
            <Head title="مساعد دعم العملاء الذكي" />

            <div
                dir="rtl"
                className="flex min-h-screen flex-col items-center justify-center bg-[#FDFDFC] px-4 py-10 text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]"
            >
                <main className="w-full max-w-2xl space-y-5">
                    {/* Header */}
                    <div className="space-y-2 text-center">
                        <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1b1b18] text-white shadow-sm dark:bg-[#EDEDEC] dark:text-[#0a0a0a]">
                            <Sparkles className="h-6 w-6" />
                        </div>
                        <h1 className="text-2xl font-semibold tracking-tight">مساعد دعم العملاء</h1>
                        <p className="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                            اسأل عن حالة طلبك، افتح تذكرة دعم، أو استفسر من قاعدة المعرفة.
                        </p>
                    </div>

                    {/* Question Form */}
                    <form
                        onSubmit={submit}
                        className="rounded-2xl border border-[#e3e3e0] bg-white p-5 shadow-sm transition-all dark:border-[#262624] dark:bg-[#141413]"
                    >
                        <label htmlFor="question" className="mb-2 block text-sm font-medium">
                            سؤالك
                        </label>

                        <textarea
                            id="question"
                            rows={3}
                            value={data.question}
                            onChange={(e) => setData('question', e.target.value)}
                            onKeyDown={(e) => {
                                if (e.key === 'Enter' && !e.shiftKey) {
                                    e.preventDefault();
                                    submit(e);
                                }
                            }}
                            placeholder="اكتب سؤالك هنا... مثال: ما حالة الطلب ORD-1001؟ (Enter للإرسال)"
                            disabled={processing}
                            className="w-full resize-none rounded-xl border border-[#e3e3e0] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#1b1b18] focus:ring-2 focus:ring-[#1b1b18]/10 disabled:opacity-60 dark:border-[#2e2e2b] dark:bg-[#0a0a0a] dark:focus:border-[#EDEDEC] dark:focus:ring-[#EDEDEC]/10"
                        />

                        {errors.question && (
                            <p className="mt-2 text-xs text-red-600 dark:text-red-400">{errors.question}</p>
                        )}

                        <div className="mt-4 flex flex-wrap items-center justify-between gap-3">
                            <div className="flex flex-wrap gap-1.5">
                                {SUGGESTIONS.map((item) => (
                                    <button
                                        key={item}
                                        type="button"
                                        onClick={() => pickSuggestion(item)}
                                        className="rounded-full border border-[#e3e3e0] px-3 py-1 text-xs text-[#706f6c] transition hover:border-[#1b1b18] hover:text-[#1b1b18] dark:border-[#2e2e2b] dark:text-[#A1A09A] dark:hover:border-[#EDEDEC] dark:hover:text-[#EDEDEC]"
                                    >
                                        {item}
                                    </button>
                                ))}
                            </div>

                            <button
                                type="submit"
                                disabled={processing || !data.question.trim()}
                                className="inline-flex items-center gap-2 rounded-xl bg-[#1b1b18] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-black disabled:cursor-not-allowed disabled:opacity-50 dark:bg-[#EDEDEC] dark:text-[#0a0a0a] dark:hover:bg-white"
                            >
                                {processing ? (
                                    <>
                                        <LoaderCircle className="h-4 w-4 animate-spin" />
                                        جاري المعالجة...
                                    </>
                                ) : (
                                    <>
                                        <Send className="h-4 w-4" />
                                        إرسال
                                    </>
                                )}
                            </button>
                        </div>
                    </form>

                    {/* Agent Pipeline (Think -> Act -> Observe) BEFORE Answer */}
                    {steps.length > 0 && (
                        <section className="rounded-2xl border border-[#e3e3e0] bg-white/80 p-4 shadow-sm dark:border-[#262624] dark:bg-[#141413]/90">
                            <div className="mb-3 flex items-center justify-between">
                                <span className="text-xs font-semibold text-[#706f6c] dark:text-[#A1A09A]">
                                    مراحل مرور السؤال (Think → Act → Observe)
                                </span>
                                <span className="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                    {steps.length} خطوات
                                </span>
                            </div>

                            <ol className="space-y-2">
                                {steps.map((item, idx) => {
                                    const config = PHASE_CONFIG[item.phase] ?? PHASE_CONFIG.respond;
                                    const PhaseIcon = config.icon;

                                    return (
                                        <li
                                            key={`${item.step}-${item.phase}-${idx}`}
                                            className="flex items-start gap-2.5 rounded-xl bg-[#FDFDFC] px-3 py-2 text-xs ring-1 ring-[#e3e3e0]/70 dark:bg-[#0d0d0c] dark:ring-[#262624]"
                                        >
                                            <span
                                                className={`inline-flex shrink-0 items-center gap-1 rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold ring-1 ring-inset ${config.badgeClass}`}
                                            >
                                                <PhaseIcon className="h-3 w-3" />
                                                {config.label}
                                            </span>

                                            <span className="min-w-0 flex-1 leading-relaxed text-[#3a3a37] dark:text-[#d4d4d0]">
                                                {item.summary}
                                            </span>
                                        </li>
                                    );
                                })}
                            </ol>
                        </section>
                    )}

                    {/* Final Answer */}
                    {answer && (
                        <section className="space-y-3 rounded-2xl border border-[#e3e3e0] bg-white p-5 shadow-sm transition-all dark:border-[#262624] dark:bg-[#141413]">
                            {lastQuestion && (
                                <div className="border-b border-[#e3e3e0] pb-3 text-xs text-[#706f6c] dark:border-[#262624] dark:text-[#A1A09A]">
                                    <span className="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">سؤالك: </span>
                                    {lastQuestion}
                                </div>
                            )}

                            <div className="flex items-start gap-3">
                                <div className="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#1b1b18] text-white dark:bg-[#EDEDEC] dark:text-[#0a0a0a]">
                                    <MessageSquareText className="h-4 w-4" />
                                </div>
                                <div className="min-w-0 flex-1 space-y-1">
                                    <h2 className="text-sm font-semibold">الإجابة النهائية</h2>
                                    <p className="whitespace-pre-line text-sm leading-relaxed text-[#3a3a37] dark:text-[#d4d4d0]">
                                        {answer}
                                    </p>
                                </div>
                            </div>
                        </section>
                    )}
                </main>
            </div>
        </>
    );
}
