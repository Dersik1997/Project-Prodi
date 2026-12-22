<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AlumniProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $alumni = AlumniProfile::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.alumni.index', compact('alumni'));
    }

    public function create(): View
    {
        return view('dashboard.alumni.form', [
            'item' => new AlumniProfile([
                'category' => 'alumni',
                'graduation_year' => (int) date('Y') - 1,
                'rating' => 5.0,
                'is_featured' => true,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('photo_file')) {
            $data['photo'] = $this->uploadPublicFile($request->file('photo_file'), 'alumni')['path'];
        } else {
            $data['photo'] = 'assets/img/story/story-1-1.jpg';
        }

        $item = AlumniProfile::create($data);
        ActivityLog::record('create', 'Alumni & Testimoni', 'Menambahkan profil kisah alumni/mahasiswa.', $item->name);

        return redirect()->route('dashboard.alumni.index')->with('success', 'Profil alumni/testimoni berhasil ditambahkan.');
    }

    public function edit(AlumniProfile $alumnus): View
    {
        return view('dashboard.alumni.form', ['item' => $alumnus]);
    }

    public function update(Request $request, AlumniProfile $alumnus): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('photo_file')) {
            $data['photo'] = $this->uploadPublicFile($request->file('photo_file'), 'alumni', $alumnus->photo)['path'];
        }

        $alumnus->update($data);
        ActivityLog::record('update', 'Alumni & Testimoni', 'Memperbarui profil kisah alumni/mahasiswa.', $alumnus->name);

        return redirect()->route('dashboard.alumni.index')->with('success', 'Profil alumni/testimoni berhasil diperbarui.');
    }

    public function destroy(AlumniProfile $alumnus): RedirectResponse
    {
        $name = $alumnus->name;
        $this->deletePublicUpload($alumnus->photo);
        $alumnus->delete();

        ActivityLog::record('delete', 'Alumni & Testimoni', 'Menghapus profil alumni/testimoni.', $name);

        return redirect()->route('dashboard.alumni.index')->with('success', 'Data alumni/testimoni berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'nim' => ['nullable', 'string', 'max:30'],
            'graduation_year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'job_title' => ['nullable', 'string', 'max:160'],
            'company' => ['nullable', 'string', 'max:180'],
            'testimonial' => ['required', 'string'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'in:alumni,mahasiswa'],
            'photo_file' => ['nullable', 'image', 'max:3072'],
        ]);

        unset($validated['photo_file']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
