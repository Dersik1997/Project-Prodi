<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Lecturer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LecturerController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $lecturers = Lecturer::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('name', 'like', $term)
                    ->orWhere('nidn', 'like', $term)
                    ->orWhere('expertise', 'like', $term)
                    ->orWhere('structural_position', 'like', $term));
            })
            ->when($request->filled('role'), function ($q) use ($request) {
                if ($request->role === 'structural') {
                    $q->where('is_structural', true);
                } elseif ($request->role === 'regular') {
                    $q->where('is_structural', false);
                }
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.lecturers.index', compact('lecturers'));
    }

    public function create(): View
    {
        return view('dashboard.lecturers.form', [
            'lecturer' => new Lecturer([
                'is_active' => true,
                'sort_order' => Lecturer::count() + 1,
                'photo' => 'assets/img/mentor/3-1.png',
                'courses_taught' => [],
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Lecturer::class, $data['name']);

        if ($request->hasFile('photo_file')) {
            $data['photo'] = $this->uploadPublicFile($request->file('photo_file'), 'lecturers')['path'];
        } else {
            $data['photo'] = $request->input('photo') ?: 'assets/img/mentor/3-1.png';
        }

        $lecturer = Lecturer::create($data);
        ActivityLog::record('create', 'Dosen & Struktural', 'Menambahkan data dosen/pejabat struktural baru.', $lecturer->name);

        return redirect()->route('dashboard.lecturers.index')->with('success', "Data dosen {$lecturer->name} berhasil ditambahkan.");
    }

    public function edit(Lecturer $lecturer): View
    {
        return view('dashboard.lecturers.form', compact('lecturer'));
    }

    public function update(Request $request, Lecturer $lecturer): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Lecturer::class, $data['name'], $lecturer->id);

        if ($request->hasFile('photo_file')) {
            $data['photo'] = $this->uploadPublicFile($request->file('photo_file'), 'lecturers', $lecturer->photo)['path'];
        }

        $lecturer->update($data);
        ActivityLog::record('update', 'Dosen & Struktural', 'Memperbarui profil dosen.', $lecturer->name);

        return redirect()->route('dashboard.lecturers.index')->with('success', "Profil {$lecturer->name} berhasil diperbarui.");
    }

    public function destroy(Lecturer $lecturer): RedirectResponse
    {
        $name = $lecturer->name;
        $this->deletePublicUpload($lecturer->photo);
        $lecturer->delete();

        ActivityLog::record('delete', 'Dosen & Struktural', 'Menghapus data dosen.', $name);

        return redirect()->route('dashboard.lecturers.index')->with('success', "Data {$name} berhasil dihapus.");
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'nidn' => ['nullable', 'string', 'max:30'],
            'nip' => ['nullable', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:180'],
            'structural_position' => ['nullable', 'string', 'max:150'],
            'functional_position' => ['nullable', 'string', 'max:100'],
            'employment_status' => ['required', 'string', 'in:Dosen Tetap,Dosen Kontrak,Laboran'],
            'expertise' => ['nullable', 'string', 'max:200'],
            'education' => ['nullable', 'string', 'max:220'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:35'],
            'office_room' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string'],
            'sinta_url' => ['nullable', 'string', 'max:255'],
            'scholar_url' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'publications_count' => ['nullable', 'integer', 'min:0'],
            'research_count' => ['nullable', 'integer', 'min:0'],
            'abdimas_count' => ['nullable', 'integer', 'min:0'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'photo_file' => ['nullable', 'image', 'max:3072'],
        ]);

        unset($validated['photo_file']);
        $validated['courses_taught'] = $this->parseLines($request->input('courses_text'));
        $validated['is_structural'] = $request->boolean('is_structural') || ! empty($validated['structural_position']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['publications_count'] = (int) ($validated['publications_count'] ?? 0);
        $validated['research_count'] = (int) ($validated['research_count'] ?? 0);
        $validated['abdimas_count'] = (int) ($validated['abdimas_count'] ?? 0);

        return $validated;
    }
}
