<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdmissionInquiry;
use App\Models\AlumniProfile;
use App\Models\ContactMessage;
use App\Models\Curriculum;
use App\Models\Lecturer;
use App\Models\Research;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function admissions(Request $request): StreamedResponse
    {
        $rows = AdmissionInquiry::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('origin_school', 'like', $term)
                    ->orWhere('program_interest', 'like', $term));
            })
            ->latest()
            ->get();

        ActivityLog::record('export', 'Pertanyaan Calon Mahasiswa', "Mengunduh rekap pertanyaan calon mahasiswa ({$rows->count()} baris).");

        return $this->streamCsv(
            'rekap-pertanyaan-calon-mahasiswa-ti-ummi-' . date('Ymd-His') . '.csv',
            ['No', 'Tanggal Masuk', 'Nama Lengkap', 'No. WhatsApp', 'Email', 'Asal Sekolah/Instansi', 'Kota/Kabupaten', 'Minat Konsentrasi', 'Pesan/Pertanyaan', 'Status Tindak Lanjut'],
            $rows->values()->map(fn (AdmissionInquiry $r, int $i) => [
                $i + 1,
                optional($r->created_at)->format('Y-m-d H:i'),
                $r->full_name,
                $r->phone,
                $r->email,
                $r->origin_school ?: '-',
                $r->city ?: '-',
                $r->program_interest ?: 'S1 Teknik Informatika',
                $r->message ?: '-',
                strtoupper($r->status),
            ])->all()
        );
    }

    public function messages(Request $request): StreamedResponse
    {
        $rows = ContactMessage::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        ActivityLog::record('export', 'Kotak Masuk', "Mengunduh arsip pesan kontak ({$rows->count()} baris).");

        return $this->streamCsv(
            'rekap-kotak-masuk-ti-ummi-' . date('Ymd-His') . '.csv',
            ['No', 'Waktu Masuk', 'Nama Pengirim', 'Email', 'Telepon', 'Subjek', 'Isi Pesan', 'Status', 'Catatan Admin'],
            $rows->values()->map(fn (ContactMessage $m, int $i) => [
                $i + 1,
                optional($m->created_at)->format('Y-m-d H:i'),
                $m->name,
                $m->email,
                $m->phone ?: '-',
                $m->subject ?: 'Pertanyaan Umum',
                $m->message,
                strtoupper($m->status),
                $m->admin_notes ?: '-',
            ])->all()
        );
    }

    public function lecturers(): StreamedResponse
    {
        $rows = Lecturer::orderBy('sort_order')->orderBy('name')->get();

        ActivityLog::record('export', 'Dosen & SDM', "Mengunduh direktori SDM dosen ({$rows->count()} dosen).");

        return $this->streamCsv(
            'borang-sdm-dosen-ti-ummi-' . date('Ymd-His') . '.csv',
            ['No', 'NIDN', 'Nama Lengkap & Gelar', 'Jabatan Fungsional', 'Jabatan Struktural', 'Pendidikan Terakhir', 'Bidang Keahlian', 'Email Institusi', 'ID SINTA', 'Google Scholar URL', 'Status'],
            $rows->values()->map(fn (Lecturer $l, int $i) => [
                $i + 1,
                $l->nidn ?: '-',
                $l->name,
                $l->functional_position ?: '-',
                $l->structural_position ?: '-',
                $l->education ?: '-',
                $l->expertise ?: '-',
                $l->email ?: '-',
                $l->sinta_url ?: '-',
                $l->scholar_url ?: '-',
                $l->is_active ? 'Aktif' : 'Nonaktif',
            ])->all()
        );
    }

    public function curriculums(Request $request): StreamedResponse
    {
        $rows = Curriculum::with(['program', 'lecturer'])
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', (int) $request->semester))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->orderBy('semester')
            ->orderBy('code')
            ->get();

        ActivityLog::record('export', 'Kurikulum', "Mengunduh struktur kurikulum OBE ({$rows->count()} mata kuliah).");

        return $this->streamCsv(
            'struktur-kurikulum-obe-ti-ummi-' . date('Ymd-His') . '.csv',
            ['No', 'Semester', 'Kode MK', 'Nama Mata Kuliah', 'Nama Inggris', 'SKS Teori', 'SKS Praktikum', 'Total SKS', 'Sifat', 'Rumpun Keilmuan', 'Prasyarat', 'Pemetaan CPL', 'Kategori MK', 'Konsentrasi', 'Dosen Pengampu', 'Ketersediaan RPS'],
            $rows->values()->map(fn (Curriculum $c, int $i) => [
                $i + 1,
                'Semester ' . $c->semester,
                $c->code,
                $c->name,
                $c->english_name ?: '-',
                $c->credits_theory,
                $c->credits_lab,
                $c->total_credits,
                $c->course_nature ?: 'Wajib',
                $c->knowledge_area ?: '-',
                $c->prerequisite ?: '-',
                ! empty($c->cpl_codes) ? implode(', ', $c->cpl_codes) : '-',
                $c->category,
                $c->program?->title ?: 'Umum / Wajib Prodi',
                $c->lecturer?->name ?: '-',
                $c->rps_file ? 'Tersedia' : 'Belum Diunggah',
            ])->all()
        );
    }

    public function researches(Request $request): StreamedResponse
    {
        $rows = Research::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->orderByDesc('year')
            ->latest()
            ->get();

        ActivityLog::record('export', 'Penelitian', "Mengunduh borang penelitian & publikasi ({$rows->count()} judul).");

        return $this->streamCsv(
            'borang-penelitian-publikasi-ti-ummi-' . date('Ymd-His') . '.csv',
            ['No', 'Tahun', 'Judul Penelitian / Publikasi', 'Ketua Peneliti', 'Anggota Tim', 'Skema / Kategori', 'Sumber Pendanaan', 'Dana Hibah (Rp)', 'Nama Jurnal / Prosiding', 'Tautan DOI / URL', 'Status'],
            $rows->values()->map(fn (Research $r, int $i) => [
                $i + 1,
                $r->year,
                $r->title,
                $r->lead_researcher,
                $r->team_members ?: '-',
                $r->category,
                $r->funding_source ?: '-',
                $r->funding_amount ?: 0,
                $r->journal_name ?: '-',
                $r->publication_url ?: '-',
                strtoupper($r->status),
            ])->all()
        );
    }

    public function alumni(): StreamedResponse
    {
        $rows = AlumniProfile::orderByDesc('graduation_year')->latest()->get();

        ActivityLog::record('export', 'Alumni', "Mengunduh data direktori & tracer alumni ({$rows->count()} profil).");

        return $this->streamCsv(
            'direktori-alumni-ti-ummi-' . date('Ymd-His') . '.csv',
            ['No', 'Nama Lengkap', 'Tahun Lulus', 'Posisi / Jabatan Saat Ini', 'Perusahaan / Instansi', 'Kategori Profil', 'Kutipan Testimoni'],
            $rows->values()->map(fn (AlumniProfile $a, int $i) => [
                $i + 1,
                $a->name,
                $a->graduation_year ?: '-',
                $a->position ?: '-',
                $a->company ?: '-',
                ucfirst($a->category ?: 'alumni'),
                $a->testimonial ?: '-',
            ])->all()
        );
    }

    private function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        $sanitizeCell = static function (mixed $value): string|int|float {
            if (is_int($value) || is_float($value)) {
                return $value;
            }
            $str = (string) $value;
            if ($str !== '-' && preg_match('/^[=+\-@\t\r]/', $str)) {
                return "'" . $str;
            }

            return $str;
        };

        return response()->streamDownload(function () use ($headers, $rows, $sanitizeCell) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel on Windows recognizes Indonesian UTF-8 columns immediately
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, array_map($sanitizeCell, $row));
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
