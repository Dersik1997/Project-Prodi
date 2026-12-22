<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $documents = Document::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . trim($request->q) . '%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.documents.index', compact('documents'));
    }

    public function create(): View
    {
        return view('dashboard.documents.form', [
            'document' => new Document([
                'category' => 'pedoman',
                'published_year' => (int) date('Y'),
                'file_type' => 'PDF',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, true);
        $data['slug'] = $this->uniqueSlug(Document::class, $data['title']);

        if ($request->hasFile('document_file')) {
            $upload = $this->uploadPublicFile($request->file('document_file'), 'documents');
            $data['file_path'] = $upload['path'];
            $data['file_type'] = $upload['extension'];
            $data['file_size'] = $upload['size'];
        }

        $doc = Document::create($data);
        ActivityLog::record('create', 'Berkas & Akreditasi', 'Mengunggah dokumen akademik/SK baru.', $doc->title);

        return redirect()->route('dashboard.documents.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit(Document $document): View
    {
        return view('dashboard.documents.form', compact('document'));
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $data = $this->validatedData($request, false);
        $data['slug'] = $this->uniqueSlug(Document::class, $data['title'], $document->id);

        if ($request->hasFile('document_file')) {
            $upload = $this->uploadPublicFile($request->file('document_file'), 'documents', $document->file_path);
            $data['file_path'] = $upload['path'];
            $data['file_type'] = $upload['extension'];
            $data['file_size'] = $upload['size'];
        }

        $document->update($data);
        ActivityLog::record('update', 'Berkas & Akreditasi', 'Memperbarui metadata/berkas dokumen.', $document->title);

        return redirect()->route('dashboard.documents.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $title = $document->title;
        $this->deletePublicUpload($document->file_path);
        $document->delete();

        ActivityLog::record('delete', 'Berkas & Akreditasi', 'Menghapus dokumen unduhan.', $title);

        return redirect()->route('dashboard.documents.index')->with('success', 'Dokumen berhasil dihapus.');
    }

    private function validatedData(Request $request, bool $isCreating): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'document_number' => ['nullable', 'string', 'max:120'],
            'category' => ['required', 'in:pedoman,formulir,akreditasi,kurikulum'],
            'description' => ['nullable', 'string'],
            'external_url' => ['nullable', 'string', 'max:255'],
            'published_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'document_file' => [$isCreating ? 'required_without:external_url' : 'nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,zip', 'max:10240'],
        ]);

        unset($validated['document_file']);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
