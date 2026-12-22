<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $slides = HeroSlide::query()->orderBy('sort_order')->latest()->get();

        return view('dashboard.sliders.index', compact('slides'));
    }

    public function create(): View
    {
        return view('dashboard.sliders.form', [
            'slide' => new HeroSlide([
                'is_active' => true,
                'sort_order' => HeroSlide::count() + 1,
                'background_image' => 'assets/img/hero/ummi-campus.jpg',
                'primary_button_text' => 'Profil Prodi',
                'primary_button_url' => '/profil',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image_file')) {
            $data['background_image'] = $this->uploadPublicFile($request->file('image_file'), 'sliders')['path'];
        } else {
            $data['background_image'] = $request->input('background_image') ?: 'assets/img/hero/ummi-campus.jpg';
        }

        $slide = HeroSlide::create($data);
        ActivityLog::record('create', 'Hero Slider', 'Menambahkan banner slider beranda baru.', $slide->title);

        return redirect()->route('dashboard.sliders.index')->with('success', 'Hero slider beranda berhasil ditambahkan.');
    }

    public function edit(HeroSlide $slider): View
    {
        return view('dashboard.sliders.form', ['slide' => $slider]);
    }

    public function update(Request $request, HeroSlide $slider): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image_file')) {
            $data['background_image'] = $this->uploadPublicFile($request->file('image_file'), 'sliders', $slider->background_image)['path'];
        } elseif ($request->filled('background_image')) {
            $data['background_image'] = $request->input('background_image');
        }

        $slider->update($data);
        ActivityLog::record('update', 'Hero Slider', 'Memperbarui banner slider beranda.', $slider->title);

        return redirect()->route('dashboard.sliders.index')->with('success', 'Perubahan hero slider berhasil disimpan.');
    }

    public function destroy(HeroSlide $slider): RedirectResponse
    {
        $title = $slider->title;
        $this->deletePublicUpload($slider->background_image);
        $slider->delete();

        ActivityLog::record('delete', 'Hero Slider', 'Menghapus banner slider beranda.', $title);

        return redirect()->route('dashboard.sliders.index')->with('success', 'Slide beranda berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'subtitle' => ['nullable', 'string', 'max:150'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:600'],
            'primary_button_text' => ['nullable', 'string', 'max:60'],
            'primary_button_url' => ['nullable', 'string', 'max:255'],
            'secondary_button_text' => ['nullable', 'string', 'max:60'],
            'secondary_button_url' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        unset($validated['image_file']);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
