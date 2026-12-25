<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdmissionInquiry;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function messages(Request $request): View
    {
        $messages = ContactMessage::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('subject', 'like', $term));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.inbox.messages', compact('messages'));
    }

    public function showMessage(ContactMessage $message): View
    {
        if ($message->status === 'unread') {
            $message->update([
                'status' => 'read',
                'read_at' => now(),
            ]);
        }

        return view('dashboard.inbox.message-detail', compact('message'));
    }

    public function updateMessage(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:unread,read,replied'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $message->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
            'read_at' => $message->read_at ?: now(),
        ]);

        ActivityLog::record('status', 'Kotak Masuk', "Memperbarui status pesan dari {$message->name} menjadi {$validated['status']}.", $message->subject ?: $message->name);

        return back()->with('success', 'Status dan catatan tindak lanjut pesan berhasil diperbarui.');
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $name = $message->name;
        $message->delete();

        ActivityLog::record('delete', 'Kotak Masuk', "Menghapus pesan kontak dari {$name}.", $name);

        return redirect()->route('dashboard.messages.index')->with('success', 'Pesan berhasil dihapus.');
    }

    public function admissions(Request $request): View
    {
        $inquiries = AdmissionInquiry::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('origin_school', 'like', $term)
                    ->orWhere('program_interest', 'like', $term));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.inbox.admissions', compact('inquiries'));
    }

    public function updateAdmission(Request $request, AdmissionInquiry $admission): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,dihubungi,terdaftar,arsip'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $admission->update($validated);
        ActivityLog::record('status', 'Pertanyaan Calon Mahasiswa', "Memperbarui tindak lanjut pertanyaan {$admission->full_name} ({$validated['status']}).", $admission->full_name);

        return back()->with('success', "Status tindak lanjut {$admission->full_name} berhasil diperbarui.");
    }

    public function destroyAdmission(AdmissionInquiry $admission): RedirectResponse
    {
        $name = $admission->full_name;
        $admission->delete();

        ActivityLog::record('delete', 'Pertanyaan Calon Mahasiswa', "Menghapus pertanyaan calon mahasiswa {$name}.", $name);

        return back()->with('success', 'Data pertanyaan calon mahasiswa berhasil dihapus.');
    }
}
