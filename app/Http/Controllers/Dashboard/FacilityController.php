<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $facilities = Facility::query()->orderBy('sort_order')->get();

        return view('dashboard.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('dashboard.facilities.form', [
            'facility' => new Facility([
                'category' => 'Laboratorium',
                'sort_order' => Facility::count() + 1,
                'is_active' => true,
                'features' => [],
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Facility::class, $data['name']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'facilities')['path'];
        } else {
            $data['image'] = 'assets/img/campus/campus-1-1.jpg';
        }

        $facility = Facility::create($data);
        ActivityLog::record('create', 'Fasilitas & Lab', 'Menambahkan fasilitas/laboratorium baru.', $facility->name);

        return redirect()->route('dashboard.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('dashboard.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Facility::class, $data['name'], $facility->id);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'facilities', $facility->image)['path'];
        }

        $facility->update($data);
        ActivityLog::record('update', 'Fasilitas & Lab', 'Memperbarui data fasilitas/laboratorium.', $facility->name);

        return redirect()->route('dashboard.facilities.index')->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $name = $facility->name;
        $this->deletePublicUpload($facility->image);
        $facility->delete();

        ActivityLog::record('delete', 'Fasilitas & Lab', 'Menghapus fasilitas/laboratorium.', $name);

        return redirect()->route('dashboard.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:150'],
            'capacity' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'image_file' => ['nullable', 'image', 'max:3072'],
        ]);

        unset($validated['image_file']);
        $validated['features'] = $this->parseLines($request->input('features_text'));
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
