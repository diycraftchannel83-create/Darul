<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Krs;
use App\Models\KrsItem;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KrsController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'tahun_akademik' => 'required|string|max:20',
            'semester_tipe' => 'required|in:Ganjil,Genap',
            'semester_ke' => 'required|integer|min:1|max:14',
            'schedule_ids' => 'required|array|min:1',
            'schedule_ids.*' => 'exists:schedules,id',
        ]);

        $studentId = $user->role === 'mahasiswa' ? $user->id : $request->input('student_id', $user->id);

        $exists = Krs::where('student_id', $studentId)
            ->where('tahun_akademik', $request->tahun_akademik)
            ->where('semester_tipe', $request->semester_tipe)
            ->exists();

        if ($exists) {
            return back()->withErrors(['krs' => 'KRS untuk semester ini sudah ada (maks. 1 KRS per semester).']);
        }

        $schedules = Schedule::with('course')->whereIn('id', $request->schedule_ids)->get();
        $totalSks = $schedules->sum(fn ($s) => $s->course->sks);

        if ($totalSks > 24) {
            return back()->withErrors(['krs' => "Total {$totalSks} SKS melebihi batas 24 SKS."]);
        }

        DB::transaction(function () use ($studentId, $request, $schedules, $totalSks) {
            $krs = Krs::create([
                'student_id' => $studentId,
                'tahun_akademik' => $request->tahun_akademik,
                'semester_tipe' => $request->semester_tipe,
                'semester_ke' => $request->semester_ke,
                'total_sks' => $totalSks,
                'tanggal_pengajuan' => now()->toDateString(),
            ]);

            foreach ($schedules as $schedule) {
                KrsItem::create([
                    'krs_id' => $krs->id,
                    'schedule_id' => $schedule->id,
                    'course_id' => $schedule->course_id,
                    'sks' => $schedule->course->sks,
                ]);
            }
        });

        return back()->with('success', 'KRS semester berhasil disimpan.');
    }

    public function inputNilai(Request $request, KrsItem $item)
    {
        $request->validate(['nilai_angka' => 'required|numeric|min:0|max:100']);
        $angka = (float) $request->nilai_angka;

        [$huruf, $bobot] = match (true) {
            $angka >= 85 => ['A', 4.0],
            $angka >= 80 => ['AB', 3.5],
            $angka >= 70 => ['B', 3.0],
            $angka >= 65 => ['BC', 2.5],
            $angka >= 55 => ['C', 2.0],
            $angka >= 40 => ['D', 1.0],
            default => ['E', 0.0],
        };

        $item->update([
            'nilai_angka' => $angka,
            'nilai_huruf' => $huruf,
            'bobot' => $bobot,
            'catatan_dosen' => $request->catatan_dosen,
        ]);

        return back()->with('success', 'Nilai berhasil disimpan.');
    }
}
