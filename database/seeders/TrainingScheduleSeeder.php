<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TrainingSchedule;
use App\Models\Coach; // 1. PASTIKAN MODEL COACH DI-IMPORT
use Illuminate\Support\Facades\DB;

class TrainingScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // KOSONGKAN TABEL DULU AGAR TIDAK DUPLIKAT JIKA SEEDER DIJALANKAN ULANG
        TrainingSchedule::query()->delete();
        DB::table('coach_training_schedule')->truncate();


        // 2. AMBIL DATA PELATIH YANG SUDAH ADA.
        // Kita ambil semua pelatih, jika tidak ada, seeder tidak akan jalan.
        $coaches = Coach::all();

        if ($coaches->isEmpty()) {
            $this->command->info('Tidak ada data pelatih ditemukan. Silakan jalankan CoachSeeder terlebih dahulu.');
            return;
        }

        $data = [
            ['day' => 'SENIN',  'time' => '14:00:00', 'place' => 'Pucung'],
            ['day' => 'SELASA', 'time' => '15:30:00', 'place' => 'Pucung'],
            ['day' => 'RABU',   'time' => '14:00:00', 'place' => 'Tirta Santika'],
            ['day' => 'KAMIS',  'time' => '15:30:00', 'place' => 'Tirta Santika'],
            ['day' => 'JUMAT',  'time' => '15:30:00', 'place' => 'Pucung'],
            ['day' => 'SABTU',  'time' => '13:30:00', 'place' => 'Pucung'],
            ['day' => 'MINGGU', 'time' => '08:00:00', 'place' => 'Pucung'],
            ['day' => 'MINGGU', 'time' => '15:30:00', 'place' => 'Pucung'],
            ['day' => 'SELASA', 'time' => '15:30:00', 'place' => 'Tirta Sari (Kelas Prestasi dan Pro)'],
            ['day' => 'KAMIS',  'time' => '15:30:00', 'place' => 'Tirta Sari (Kelas Prestasi dan Pro)'],
            ['day' => 'MINGGU', 'time' => '13:00:00', 'place' => 'Tirta Sari (Kelas Prestasi dan Pro)'],
            ['day' => 'SABTU',  'time' => '15:30:00', 'place' => 'Tirta Sari (Kelas Prestasi dan Pro)'],
            ['day' => 'MINGGU', 'time' => '15:30:00', 'place' => 'Tirta Sari (Kelas Mahir)'],
        ];

        foreach ($data as $item) {
            // Buat jadwal baru
            $schedule = TrainingSchedule::create($item);

            // 3. HUBUNGKAN JADWAL DENGAN PELATIH
            // Set a real capacity so new slots are available instead of defaulting to full (quota 0).
            // 'attach' akan mengisi data ke tabel pivot coach_training_schedule.
            $schedule->coaches()->attach($coaches->random()->id, ['quota' => 5]);
        }

        // Keep two predictable full slots in seeded data for testing the capacity UI and validation.
        $fullTestSlots = DB::table('coach_training_schedule')
            ->orderBy('training_schedule_id')
            ->limit(2)
            ->get();
        $activeMemberIds = DB::table('members')
            ->where('status', 'AKTIF')
            ->orderBy('id')
            ->limit($fullTestSlots->count() * 5)
            ->pluck('id');

        foreach ($fullTestSlots as $slotIndex => $slot) {
            foreach ($activeMemberIds->slice($slotIndex * 5, 5) as $memberId) {
                DB::table('member_training_assignments')->updateOrInsert(
                    ['member_id' => $memberId, 'coach_id' => $slot->coach_id],
                    ['created_at' => now(), 'updated_at' => now()]
                );

                DB::table('member_schedules')->insert([
                    'member_id' => $memberId,
                    'coach_id' => $slot->coach_id,
                    'training_schedule_id' => $slot->training_schedule_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
