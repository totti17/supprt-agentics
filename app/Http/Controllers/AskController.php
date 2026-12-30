<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AskController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('welcome', [
            'lastQuestion' => $request->session()->get('lastQuestion'),
            'answer' => $request->session()->get('answer'),
        ]);
    }

    public function ask(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:500'],
        ], [
            'question.required' => 'من فضلك اكتب سؤالك أولاً.',
            'question.min' => 'السؤال قصير جداً، اكتب حرفين على الأقل.',
            'question.max' => 'السؤال طويل جداً (الحد الأقصى 500 حرف).',
        ]);

        $question = trim($validated['question']);
        $answer = $this->generateAnswer($question);

        return back()->with([
            'lastQuestion' => $question,
            'answer' => $answer,
        ]);
    }

    private function generateAnswer(string $question): string
    {
        $normalized = mb_strtolower($question);

        if (str_contains($normalized, 'laravel') || str_contains($normalized, 'لارافيل')) {
            return 'Laravel هو إطار عمل PHP حديث وسريع لبناء تطبيقات الويب، يدير قواعد البيانات والمسارات والحماية بسهولة، ويعمل هنا كـ Backend.';
        }

        if (str_contains($normalized, 'typescript') || str_contains($normalized, 'تايب')) {
            return 'TypeScript هي نسخة مطوّرة من JavaScript تضيف الأنواع (Types)، مما يمنع الأخطاء قبل تشغيل الكود ويجعل المشروع أسهل في الصيانة.';
        }

        if (str_contains($normalized, 'react') || str_contains($normalized, 'رياكت')) {
            return 'React هي مكتبة لبناء واجهات مستخدم تفاعلية وسلسة عبر مكوّنات (Components)، وتتواصل هنا مع Laravel مباشرة عبر Inertia.js بدون إعادة تحميل الصفحة.';
        }

        if (str_contains($normalized, 'وقت') || str_contains($normalized, 'ساعة') || str_contains($normalized, 'تاريخ')) {
            return 'الوقت الحالي على السيرفر هو: '.now()->format('Y-m-d h:i A').'.';
        }

        if (str_contains($normalized, 'سلام') || str_contains($normalized, 'اهلا') || str_contains($normalized, 'أهلا') || str_contains($normalized, 'مرحبا')) {
            return 'أهلاً بك! اكتب أي سؤال تريده وسأرد عليك بإجابة واضحة وبسيطة.';
        }

        return "تم استلام سؤالك: «{$question}». النموذج يعمل بنجاح بين React + TypeScript و Laravel — يمكنك الآن ربط دالة generateAnswer بأي API أو ذكاء اصطناعي للحصول على إجابات ديناميكية.";
    }
}
