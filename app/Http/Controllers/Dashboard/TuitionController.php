<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TuitionPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TuitionController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $packages = TuitionPackage::query()->orderBy('sort_order')->get();

        return view('dashboard.tuitions.index', compact('packages'));
    }

    public function create(): View
    {
        return view('dashboard.tuitions.form', [
            'package' => new TuitionPackage([
                'period_label' => 'per semester',
                'sort_order' => TuitionPackage::count() + 1,
                'is_active' => true,
                'scholarships' => [],
                'additional_costs' => [],
                'payment_options' => [],
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'tuitions')['path'];
        } else {
            $data['image'] = 'assets/img/normal/price-img1.jpg';
        }

        $pkg = TuitionPackage::create($data);
        ActivityLog::record('create', 'Biaya & Beasiswa', 'Menambahkan skema biaya pendidikan baru.', $pkg->name);

        return redirect()->route('dashboard.tuitions.index')->with('success', 'Skema biaya & beasiswa berhasil ditambahkan.');
    }

    public function edit(TuitionPackage $tuition): View
    {
        return view('dashboard.tuitions.form', ['package' => $tuition]);
    }

    public function update(Request $request, TuitionPackage $tuition): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'tuitions', $tuition->image)['path'];
        }

        $tuition->update($data);
        ActivityLog::record('update', 'Biaya & Beasiswa', 'Memperbarui skema biaya pendidikan.', $tuition->name);

        return redirect()->route('dashboard.tuitions.index')->with('success', 'Skema biaya pendidikan berhasil diperbarui.');
    }

    public function destroy(TuitionPackage $tuition): RedirectResponse
    {
        $name = $tuition->name;
        $this->deletePublicUpload($tuition->image);
        $tuition->delete();

        ActivityLog::record('delete', 'Biaya & Beasiswa', 'Menghapus skema biaya pendidikan.', $name);

        return redirect()->route('dashboard.tuitions.index')->with('success', 'Skema biaya pendidikan berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'fee_range' => ['required', 'string', 'max:120'],
            'period_label' => ['required', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'image_file' => ['nullable', 'image', 'max:3072'],
        ]);

        unset($validated['image_file']);
        $validated['scholarships'] = $this->parseLines($request->input('scholarships_text'));
        $validated['additional_costs'] = $this->parseLines($request->input('costs_text'));
        $validated['payment_options'] = $this->parseLines($request->input('payments_text'));
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
