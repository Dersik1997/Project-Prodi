<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::query()->orderBy('sort_order')->get();

        return view('dashboard.faqs.index', compact('faqs'));
    }

    public function create(): View
    {
        return view('dashboard.faqs.form', [
            'faq' => new Faq([
                'category' => 'Umum & Akreditasi',
                'sort_order' => Faq::count() + 1,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $faq = Faq::create($data);

        ActivityLog::record('create', 'FAQ', 'Menambahkan butir tanya-jawab baru.', $faq->question);

        return redirect()->route('dashboard.faqs.index')->with('success', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq): View
    {
        return view('dashboard.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validatedData($request));
        ActivityLog::record('update', 'FAQ', 'Memperbarui butir tanya-jawab.', $faq->question);

        return redirect()->route('dashboard.faqs.index')->with('success', 'Pertanyaan FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $question = $faq->question;
        $faq->delete();

        ActivityLog::record('delete', 'FAQ', 'Menghapus butir tanya-jawab.', $question);

        return redirect()->route('dashboard.faqs.index')->with('success', 'Pertanyaan FAQ berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'category' => ['required', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
