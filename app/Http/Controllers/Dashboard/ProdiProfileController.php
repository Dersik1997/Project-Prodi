<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Lecturer;
use App\Models\ProdiProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdiProfileController extends Controller
{
    use HandlesUploads;

    public function edit(): View
    {
        $profile = ProdiProfile::current();
        $activeLecturersCount = Lecturer::where('is_active', true)->count();

        return view('dashboard.profile.edit', compact('profile', 'activeLecturersCount'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = ProdiProfile::query()->first() ?? new ProdiProfile();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'short_name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:20'],
            'degree' => ['required', 'string', 'max:120'],
            'faculty' => ['required', 'string', 'max:150'],
            'university' => ['required', 'string', 'max:180'],
            'accreditation' => ['required', 'string', 'max:60'],
            'accreditation_number' => ['nullable', 'string', 'max:180'],
            'established_year' => ['required', 'integer', 'min:1950', 'max:2100'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_description' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'missions_text' => ['nullable', 'string'],
            'goals_text' => ['nullable', 'string'],
            'kaprodi_name' => ['nullable', 'string', 'max:150'],
            'kaprodi_title' => ['nullable', 'string', 'max:150'],
            'kaprodi_message' => ['nullable', 'string'],
            'kaprodi_photo_file' => ['nullable', 'image', 'max:3072'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:15'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'map_embed_url' => ['nullable', 'string'],
            'youtube_profile_url' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'stat_students' => ['required', 'integer', 'min:0'],
            'stat_alumni' => ['required', 'integer', 'min:0'],
            'stat_partners' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('kaprodi_photo_file')) {
            $upload = $this->uploadPublicFile($request->file('kaprodi_photo_file'), 'profile', $profile->kaprodi_photo);
            $profile->kaprodi_photo = $upload['path'];
        }

        unset($validated['missions_text'], $validated['goals_text'], $validated['kaprodi_photo_file']);

        if (! $request->filled('whatsapp') && $request->filled('phone')) {
            $digits = preg_replace('/\D+/', '', (string) $validated['phone']);
            if (str_starts_with($digits, '0')) {
                $digits = '62' . substr($digits, 1);
            }
            $validated['whatsapp'] = $digits ?: null;
        }

        $profile->fill($validated);
        $profile->stat_lecturers = Lecturer::where('is_active', true)->count();
        $profile->missions = $this->parseLines($request->input('missions_text'));
        $profile->goals = $this->parseLines($request->input('goals_text'));
        $profile->save();

        ActivityLog::record('update', 'Identitas Prodi', 'Memperbarui profil, visi-misi, dan pengaturan utama Program Studi.', $profile->name);

        return back()->with('success', 'Identitas, Visi-Misi, dan Pengaturan Program Studi berhasil disimpan.');
    }
}
