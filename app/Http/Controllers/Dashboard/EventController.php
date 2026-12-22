<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $events = Event::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub->where('title', 'like', $term)->orWhere('location', 'like', $term));
            })
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('dashboard.events.form', [
            'event' => new Event([
                'type' => request('type', 'agenda'),
                'category_label' => request('type') === 'pengabdian' ? 'Pengabdian Masyarakat (PkM)' : 'Seminar & Workshop',
                'event_date' => now()->addDays(7),
                'time_range' => '08:30 - 15:00 WIB',
                'organizer' => 'Prodi Teknik Informatika UMMI',
                'status' => 'upcoming',
                'is_featured' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Event::class, $data['title']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'events')['path'];
        } else {
            $data['image'] = 'assets/img/event/event-1-1.jpg';
        }

        $event = Event::create($data);
        ActivityLog::record('create', 'Pengabdian & Agenda', "Menambahkan {$event->type_label}: {$event->title}.", $event->title);

        return redirect()->route('dashboard.events.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        return view('dashboard.events.form', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Event::class, $data['title'], $event->id);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'events', $event->image)['path'];
        }

        $event->update($data);
        ActivityLog::record('update', 'Pengabdian & Agenda', "Memperbarui kegiatan: {$event->title}.", $event->title);

        return redirect()->route('dashboard.events.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $title = $event->title;
        $this->deletePublicUpload($event->image);
        $event->delete();

        ActivityLog::record('delete', 'Pengabdian & Agenda', 'Menghapus data kegiatan.', $title);

        return redirect()->route('dashboard.events.index')->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:agenda,pengabdian'],
            'category_label' => ['required', 'string', 'max:80'],
            'event_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:event_date'],
            'time_range' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:200'],
            'organizer' => ['nullable', 'string', 'max:180'],
            'speaker' => ['nullable', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'registration_url' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:upcoming,completed,draft'],
            'image_file' => ['nullable', 'image', 'max:3072'],
        ]);

        unset($validated['image_file']);
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }
}
