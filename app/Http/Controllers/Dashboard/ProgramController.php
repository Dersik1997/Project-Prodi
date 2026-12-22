<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $programs = Program::query()->withCount('curriculums')->orderBy('sort_order')->get();

        return view('dashboard.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('dashboard.programs.form', [
            'program' => new Program([
                'category' => 'Konsentrasi Utama',
                'degree_level' => 'S1 - Sarjana Komputer (S.Kom.)',
                'duration' => '8 Semester (4 Tahun)',
                'credits' => 144,
                'language' => 'Indonesia & Inggris',
                'quota' => 60,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => Program::count() + 1,
                'career_prospects' => [],
                'learning_outcomes' => [],
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Program::class, $data['title']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'programs')['path'];
        } else {
            $data['image'] = 'assets/img/academic/academic1-1.jpg';
        }

        $program = Program::create($data);
        ActivityLog::record('create', 'Konsentrasi & Program', 'Menambahkan program/konsentrasi akademik baru.', $program->title);

        return redirect()->route('dashboard.programs.index')->with('success', 'Program / Konsentrasi berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('dashboard.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Program::class, $data['title'], $program->id);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'programs', $program->image)['path'];
        }

        $program->update($data);
        ActivityLog::record('update', 'Konsentrasi & Program', 'Memperbarui program/konsentrasi akademik.', $program->title);

        return redirect()->route('dashboard.programs.index')->with('success', 'Data program akademik berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $title = $program->title;
        $this->deletePublicUpload($program->image);
        $program->delete();

        ActivityLog::record('delete', 'Konsentrasi & Program', 'Menghapus program/konsentrasi akademik.', $title);

        return redirect()->route('dashboard.programs.index')->with('success', 'Program akademik berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'degree_level' => ['required', 'string', 'max:80'],
            'duration' => ['required', 'string', 'max:60'],
            'credits' => ['required', 'integer', 'min:1', 'max:200'],
            'language' => ['required', 'string', 'max:80'],
            'quota' => ['required', 'integer', 'min:1'],
            'tuition_info' => ['nullable', 'string', 'max:120'],
            'excerpt' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'image_file' => ['nullable', 'image', 'max:3072'],
        ]);

        unset($validated['image_file']);
        $validated['career_prospects'] = $this->parseLines($request->input('career_text'));
        $validated['learning_outcomes'] = $this->parseLines($request->input('outcomes_text'));
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
