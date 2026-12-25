<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Curriculum;
use App\Models\Lecturer;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CurriculumController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $courses = Curriculum::query()
            ->with(['program', 'lecturer'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub->where('code', 'like', $term)
                    ->orWhere('name', 'like', $term)
                    ->orWhere('english_name', 'like', $term)
                    ->orWhere('knowledge_area', 'like', $term));
            })
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', (int) $request->semester))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('course_nature'), fn ($q) => $q->where('course_nature', $request->course_nature))
            ->when($request->filled('knowledge_area'), fn ($q) => $q->where('knowledge_area', $request->knowledge_area))
            ->orderBy('semester')
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        $totalSks = (int) Curriculum::where('is_active', true)->sum('total_credits');
        $wajibSks = (int) Curriculum::where('is_active', true)->where('course_nature', 'Wajib')->sum('total_credits');
        $pilihanSks = (int) Curriculum::where('is_active', true)->where('course_nature', 'Pilihan')->sum('total_credits');
        $knowledgeAreas = Curriculum::query()
            ->whereNotNull('knowledge_area')
            ->where('knowledge_area', '!=', '')
            ->distinct()
            ->orderBy('knowledge_area')
            ->pluck('knowledge_area');

        return view('dashboard.curriculums.index', compact('courses', 'totalSks', 'wajibSks', 'pilihanSks', 'knowledgeAreas'));
    }

    public function create(): View
    {
        return view('dashboard.curriculums.form', [
            'course' => new Curriculum([
                'semester' => 1,
                'credits_theory' => 2,
                'credits_lab' => 1,
                'category' => 'Wajib Prodi',
                'course_nature' => 'Wajib',
                'cpl_codes' => [],
                'is_active' => true,
            ]),
            'programs' => Program::orderBy('title')->get(),
            'lecturers' => Lecturer::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('rps_upload')) {
            $data['rps_file'] = $this->uploadPublicFile($request->file('rps_upload'), 'rps')['path'];
        }

        $course = Curriculum::create($data);
        ActivityLog::record('create', 'Kurikulum', "Menambahkan mata kuliah {$course->code} - {$course->name}.", $course->name);

        return redirect()->route('dashboard.curriculums.index')->with('success', "Mata kuliah {$course->code} berhasil ditambahkan.");
    }

    public function edit(Curriculum $curriculum): View
    {
        return view('dashboard.curriculums.form', [
            'course' => $curriculum,
            'programs' => Program::orderBy('title')->get(),
            'lecturers' => Lecturer::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Curriculum $curriculum): RedirectResponse
    {
        $data = $this->validatedData($request, $curriculum->id);

        if ($request->hasFile('rps_upload')) {
            $data['rps_file'] = $this->uploadPublicFile($request->file('rps_upload'), 'rps', $curriculum->rps_file)['path'];
        }

        $curriculum->update($data);
        ActivityLog::record('update', 'Kurikulum', "Memperbarui mata kuliah {$curriculum->code}.", $curriculum->name);

        return redirect()->route('dashboard.curriculums.index')->with('success', "Mata kuliah {$curriculum->code} berhasil diperbarui.");
    }

    public function destroy(Curriculum $curriculum): RedirectResponse
    {
        $label = "{$curriculum->code} - {$curriculum->name}";
        $this->deletePublicUpload($curriculum->rps_file);
        $curriculum->delete();

        ActivityLog::record('delete', 'Kurikulum', 'Menghapus mata kuliah dari struktur kurikulum.', $label);

        return redirect()->route('dashboard.curriculums.index')->with('success', "Mata kuliah {$label} berhasil dihapus.");
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:25', 'unique:curriculums,code' . ($ignoreId ? ",{$ignoreId}" : '')],
            'name' => ['required', 'string', 'max:200'],
            'english_name' => ['nullable', 'string', 'max:200'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'credits_theory' => ['required', 'integer', 'min:0', 'max:8'],
            'credits_lab' => ['required', 'integer', 'min:0', 'max:6'],
            'category' => ['required', 'string', 'max:80'],
            'course_nature' => ['nullable', 'in:Wajib,Pilihan'],
            'knowledge_area' => ['nullable', 'string', 'max:120'],
            'prerequisite' => ['nullable', 'string', 'max:255'],
            'cpl_codes' => ['nullable', 'array'],
            'cpl_codes.*' => ['string', 'max:20'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'lecturer_id' => ['nullable', 'exists:lecturers,id'],
            'description' => ['nullable', 'string'],
            'rps_upload' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        unset($validated['rps_upload']);
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['course_nature'] = $validated['course_nature'] ?? 'Wajib';
        $validated['cpl_codes'] = array_values(array_filter($validated['cpl_codes'] ?? []));
        $validated['total_credits'] = (int) $validated['credits_theory'] + (int) $validated['credits_lab'];
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
