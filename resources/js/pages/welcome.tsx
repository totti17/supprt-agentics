import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle, MessageSquareText, Send, Sparkles } from 'lucide-react';
import { FormEventHandler } from 'react';

type AskForm = {
    question: string;
};

interface WelcomeProps {
    lastQuestion?: string | null;
    answer?: string | null;
}

const SUGGESTIONS = [
    'هل متاح استبدال',
    'حالة الطلب رقم  ****',
    'كم تكلفة التوصيل ل مدينة نصر القاهرة',
];

export default function Welcome({ lastQuestion, answer }: WelcomeProps) {
    const { data, setData, post, processing, errors, reset } = useForm<AskForm>({
        question: '',
    });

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
            <Head title="اسأل سؤالاً" />

            <div
                dir="rtl"
                className="flex min-h-screen flex-col items-center justify-center bg-[#FDFDFC] px-4 py-10 text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]"
            >
                <main className="w-full max-w-xl space-y-6">
                    <div className="space-y-2 text-center">
                        <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1b1b18] text-white shadow-sm dark:bg-[#EDEDEC] dark:text-[#0a0a0a]">
                            <Sparkles className="h-6 w-6" />
                        </div>
                        <h1 className="text-2xl font-semibold tracking-tight">اسألني أي سؤال</h1>
                        <p className="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                            اكتب سؤالك بالأسفل وستحصل على إجابة واضحة وبسيطة فوراً.
                        </p>
                    </div>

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
                            placeholder="اكتب سؤالك هنا... (اضغط Enter للإرسال)"
                            disabled={processing}
                            className="w-full resize-none rounded-xl border border-[#e3e3e0] bg-[#FDFDFC] px-4 py-3 text-sm outline-none transition focus:border-[#1b1b18] focus:ring-2 focus:ring-[#1b1b18]/10 disabled:opacity-60 dark:border-[#2e2e2b] dark:bg-[#0a0a0a] dark:focus:border-[#EDEDEC] dark:focus:ring-[#EDEDEC]/10"
                        />

                        {errors.question && (
                            <p className="mt-2 text-xs text-red-600 dark:text-red-400">{errors.question}</p>
                        )}

                        <div className="mt-4 flex flex-wrap items-center justify-between gap-3">
                            <div className="flex flex-wrap gap-2">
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
                                        جاري الإرسال...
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

                    {answer && (
                        <section className="space-y-3 rounded-2xl border border-[#e3e3e0] bg-white p-5 shadow-sm transition-all dark:border-[#262624] dark:bg-[#141413]">
                            {lastQuestion && (
                                <div className="border-b border-[#e3e3e0] pb-3 text-xs text-[#706f6c] dark:border-[#262624] dark:text-[#A1A09A]">
                                    <span className="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">سؤالك: </span>
                                    {lastQuestion}
                                </div>
                            )}

                            <div className="flex items-start gap-3">
                                <div className="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#f3f3f1] text-[#1b1b18] dark:bg-[#222220] dark:text-[#EDEDEC]">
                                    <MessageSquareText className="h-4 w-4" />
                                </div>
                                <div className="space-y-1">
                                    <h2 className="text-sm font-semibold">الإجابة</h2>
                                    <p className="text-sm leading-relaxed text-[#4b4b47] dark:text-[#d4d4d0]">{answer}</p>
                                </div>
                            </div>
                        </section>
                    )}
                </main>
            </div>
        </>
    );
}
