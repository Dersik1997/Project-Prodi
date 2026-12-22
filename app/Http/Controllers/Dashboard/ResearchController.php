<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Lecturer;
use App\Models\Research;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $researches = Research::query()
            ->with('lecturer')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('title', 'like', $term)
                    ->orWhere('lead_researcher', 'like', $term)
                    ->orWhere('journal_name', 'like', $term));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('year'), fn ($q) => $q->where('year', (int) $request->year))
            ->orderByDesc('year')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.researches.index', compact('researches'));
    }

    public function create(): View
    {
        return view('dashboard.researches.form', [
            'research' => new Research([
                'year' => (int) date('Y'),
                'category' => 'Hibah Kemdiktisaintek',
                'status' => 'published',
                'is_featured' => true,
            ]),
            'lecturers' => Lecturer::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Research::class, $data['title']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'researches')['path'];
        } else {
            $data['image'] = 'assets/img/research/research_1_1.jpg';
        }

        $research = Research::create($data);
        ActivityLog::record('create', 'Penelitian & Jurnal', 'Menambahkan data penelitian/publikasi ilmiah.', $research->title);

        return redirect()->route('dashboard.researches.index')->with('success', 'Data penelitian & publikasi berhasil ditambahkan.');
    }

    public function edit(Research $research): View
    {
        return view('dashboard.researches.form', [
            'research' => $research,
            'lecturers' => Lecturer::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Research $research): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Research::class, $data['title'], $research->id);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'researches', $research->image)['path'];
        }

        $research->update($data);
        ActivityLog::record('update', 'Penelitian & Jurnal', 'Memperbarui data penelitian/publikasi ilmiah.', $research->title);

        return redirect()->route('dashboard.researches.index')->with('success', 'Data penelitian berhasil diperbarui.');
    }

    public function destroy(Research $research): RedirectResponse
    {
        $title = $research->title;
        $this->deletePublicUpload($research->image);
        $research->delete();

        ActivityLog::record('delete', 'Penelitian & Jurnal', 'Menghapus data penelitian.', $title);

        return redirect()->route('dashboard.researches.index')->with('success', 'Data penelitian berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'lecturer_id' => ['nullable', 'exists:lecturers,id'],
            'lead_researcher' => ['required', 'string', 'max:180'],
            'team_members' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'funding_source' => ['nullable', 'string', 'max:180'],
            'funding_amount' => ['nullable', 'integer', 'min:0'],
            'journal_name' => ['nullable', 'string', 'max:220'],
            'publication_url' => ['nullable', 'string', 'max:255'],
            'abstract' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'status' => ['required', 'in:published,ongoing,draft'],
            'image_file' => ['nullable', 'image', 'max:3072'],
        ]);

        unset($validated['image_file']);
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }
}
