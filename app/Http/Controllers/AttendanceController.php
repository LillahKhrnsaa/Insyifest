<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Coach;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    /**
     * Simpan data absensi baru.
     */
    public function index()
    {
        // 1. Data Coach & Jadwalnya untuk dropdown di Modal
        $coach = Coach::with('trainingSchedules')->where('user_id', Auth::id())->firstOrFail();

        // 2. Data SEMUA Member untuk fitur Search di Modal
        // Kita ambil id, nama (lewat user), dan kategori
        $allMembers = Member::with('user:id,name')->get();

        // 3. Data Riwayat Absensi untuk Tabel
        $attendances = Attendance::where('coach_id', $coach->id)
                        ->with(['schedule', 'members'])
                        ->withCount('members')
                        ->latest()
                        ->get();

        return view('coach.dashboard', compact('coach', 'allMembers', 'attendances'));
    }
    public function store(Request $request)
    {
        // 1. Validasi
        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'required', // Jam latihan aktual
            'schedule_id' => 'nullable|exists:training_schedules,id',
            'place' => 'required|string|max:255',
            'members' => 'nullable|array',
            'members.*' => 'integer|distinct|exists:members,id',
            'notes' => 'nullable|string|max:5000',
            'photo' => 'nullable|image|max:2048',
        ]);

        $coach = Coach::where('user_id', Auth::id())->firstOrFail();

        if (! empty($validated['schedule_id']) && ! $coach->trainingSchedules()->whereKey($validated['schedule_id'])->exists()) {
            return back()->withErrors(['schedule_id' => 'Jadwal ini bukan jadwal latihan Anda.'])->withInput();
        }

        $memberIds = array_values(array_unique($validated['members'] ?? []));
        if ($memberIds && $coach->members()
            ->whereIn('members.id', $memberIds)
            ->where('members.status', 'AKTIF')
            ->whereHas('user', fn ($query) => $query->where('active', 1))
            ->count() !== count($memberIds)) {
            return back()->withErrors(['members' => 'Pilih hanya atlet aktif dalam binaan Anda.'])->withInput();
        }

        // 2. Handle Foto
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('attendance_photos', 'public');
        }

        try {
            DB::beginTransaction();

            // 3. Simpan Header Absensi
            $attendance = Attendance::create([
                'coach_id'    => $coach->id,
                'schedule_id' => $validated['schedule_id'] ?? null,
                'date'        => $validated['date'],
                'time'        => $validated['time'],
                'place'       => $validated['place'],
                'notes'       => $validated['notes'] ?? null,
                'photo_path'  => $photoPath,
            ]);

            // 4. Sinkronisasi Member (Absensi Lintas Murid)
            if ($memberIds) {
                $attendance->members()->sync($memberIds);
            }

            DB::commit();
            return back()->with('success', 'Absensi berhasil dicatat!');

        } catch (\Exception $e) {
            DB::rollBack();
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            Log::error('Gagal simpan absensi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan data.');
        }
    }
}
