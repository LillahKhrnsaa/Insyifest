<?php

namespace App\Livewire;

use App\Models\Coach;
use App\Models\CoachSchedule;
use App\Models\Member;
use App\Models\TrainingPackage;
use App\Models\TrainingSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class MemberRegistrationForm extends Component
{
    // Form fields
    public $namaLengkap;
    public $noTelepon;
    public $pekerjaanAyah;
    public $jenisKelamin;
    public $tanggalLahir;
    public $paketLatihan;
    public $kelas; // UI-only field
    public $coach1, $coach2, $coach3;
    public $password;
    public $password_confirmation;
    public $selectedSchedules = [];

    // Success Modal Data
    public $isSuccessModalOpen = false;
    public $registeredData = [];

    // Data for view
    public $coachesData = [];
    public $packagesData = [];
    public $schedulesByDay = [];
    public $maxCoaches = 1;

    public function mount()
    {
        $this->packagesData = TrainingPackage::query()
            ->orderBy('id')
            ->get()
            ->unique(fn ($package) => Str::lower(trim($package->name)) . '|' . number_format((float) $package->price, 2, '.', ''))
            ->values();
        $this->coachesData = Coach::with('user')
            ->whereHas('user', fn ($query) => $query->where('active', 1))
            ->get();
        $this->resetSchedules();
    }

    public function updatedPaketLatihan($value)
    {
        $this->kelas = null;
        $this->resetCoaches();
        $this->resetSchedules();

        $package = TrainingPackage::find($value);
        $this->maxCoaches = $package && ! str_contains(strtolower($package->name), '4x') ? 3 : 1;

        if (! $package) {
            $this->paketLatihan = null;
        }
    }

    public function resetPackage(): void
    {
        $this->paketLatihan = null;
        $this->kelas = null;
        $this->maxCoaches = 1;
        $this->resetCoaches();
        $this->resetSchedules();
        $this->resetValidation(['paketLatihan', 'kelas', 'coach1', 'coach2', 'coach3', 'selectedSchedules']);
    }

    public function updatedKelas()
    {
        $this->resetCoaches();
        $this->resetSchedules();
    }

    public function resetCoaches()
    {
        $this->coach1 = null;
        $this->coach2 = null;
        $this->coach3 = null;
    }

    public function resetSchedules()
    {
        $this->schedulesByDay = [
            'Senin' => [],
            'Selasa' => [],
            'Rabu' => [],
            'Kamis' => [],
            'Jumat' => [],
            'Sabtu' => [],
            'Minggu' => [],
        ];
        // Kita gunakan array flat untuk menyimpan pivot_id yang dipilih
        // agar lebih fleksibel dalam validasi dan penyimpanan
        $this->selectedSchedules = []; 
    }

    public function updatedCoach1() { $this->refreshSchedules(); }
    public function updatedCoach2() { $this->refreshSchedules(); }
    public function updatedCoach3() { $this->refreshSchedules(); }

    public function refreshSchedules()
    {
        $this->resetSchedules();

        $coachIds = array_filter([$this->coach1, $this->coach2, $this->coach3]);
        if (empty($coachIds)) return;

        // Load schedules and coach names in one query instead of resolving each coach in a loop.
        $coachSchedules = DB::table('coach_training_schedule')
            ->join('training_schedules', 'coach_training_schedule.training_schedule_id', '=', 'training_schedules.id')
            ->join('coaches', 'coach_training_schedule.coach_id', '=', 'coaches.id')
            ->join('users', 'coaches.user_id', '=', 'users.id')
            ->whereIn('coach_training_schedule.coach_id', $coachIds)
            ->where('users.active', 1)
            ->select(
                'training_schedules.*', 
                'coach_training_schedule.quota', 
                'coach_training_schedule.coach_id',
                'coach_training_schedule.id as pivot_id',
                'users.name as coach_name'
            )
            ->orderBy('coach_training_schedule.quota', 'desc')
            ->get();

        $usageBySlot = DB::table('member_schedules')
            ->join('members', 'member_schedules.member_id', '=', 'members.id')
            ->join('users', 'members.user_id', '=', 'users.id')
            ->whereIn('member_schedules.coach_id', $coachIds)
            ->whereIn('member_schedules.training_schedule_id', $coachSchedules->pluck('id')->unique())
            ->where('members.status', 'AKTIF')
            ->where('users.active', 1)
            ->groupBy('member_schedules.coach_id', 'member_schedules.training_schedule_id')
            ->selectRaw('member_schedules.coach_id, member_schedules.training_schedule_id, COUNT(*) as usage_count')
            ->get()
            ->keyBy(fn ($row) => $row->coach_id . ':' . $row->training_schedule_id);

        foreach ($coachSchedules as $schedule) {
            $translatedDay = $this->translateDay($schedule->day);
            $usage = (int) ($usageBySlot->get($schedule->coach_id . ':' . $schedule->id)->usage_count ?? 0);

            $this->schedulesByDay[$translatedDay][] = [
                'id' => $schedule->id,
                'pivot_id' => $schedule->pivot_id,
                'coach_id' => $schedule->coach_id,
                'coach_name' => $schedule->coach_name,
                'time' => Carbon::parse($schedule->time)->format('H:i'),
                'place' => $schedule->place,
                'quota' => $schedule->quota,
                'usage' => $usage,
                'is_full' => $usage >= $schedule->quota,
            ];
        }
    }

    public function toggleSchedule($day, $coachId, $scheduleId)
    {
        // Jika sudah terpilih, maka kita hapus (unselect)
        if (isset($this->selectedSchedules[$day][$coachId]) && $this->selectedSchedules[$day][$coachId] == $scheduleId) {
            unset($this->selectedSchedules[$day][$coachId]);
            
            // Bersihkan array day jika kosong agar tidak mengganggu validasi min:1
            if (empty($this->selectedSchedules[$day])) {
                unset($this->selectedSchedules[$day]);
            }
        } else {
            // Jika belum terpilih, kita set
            $this->selectedSchedules[$day][$coachId] = $scheduleId;
        }
    }

    private function translateDay($day)
    {
        return match (strtoupper($day)) {
            'MONDAY', 'SENIN' => 'Senin',
            'TUESDAY', 'SELASA' => 'Selasa',
            'WEDNESDAY', 'RABU' => 'Rabu',
            'THURSDAY', 'KAMIS' => 'Kamis',
            'FRIDAY', 'JUMAT' => 'Jumat',
            'SATURDAY', 'SABTU' => 'Sabtu',
            'SUNDAY', 'MINGGU' => 'Minggu',
            default => $day,
        };
    }

    public function submit()
    {
        $this->resetValidation('rateLimit');

        // Batasi kiriman pendaftaran akun publik per IP, tanpa membatasi
        // interaksi Livewire lain di aplikasi.
        $rateLimitKey = 'public-member-registration:' . request()->ip();
        $maxAttempts = 5;
        $decaySeconds = 600;

        if (RateLimiter::tooManyAttempts($rateLimitKey, $maxAttempts)) {
            $retryAfter = RateLimiter::availableIn($rateLimitKey);
            $this->addError(
                'rateLimit',
                'Terlalu banyak percobaan pendaftaran. Silakan coba lagi dalam ' . ceil($retryAfter / 60) . ' menit.'
            );

            return;
        }

        RateLimiter::hit($rateLimitKey, $decaySeconds);

        $rules = [
            'namaLengkap' => 'required|string|max:255',
            'noTelepon' => 'required|string|max:20|unique:users,phone',
            'pekerjaanAyah' => 'required|string|max:255',
            'jenisKelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggalLahir' => 'required|date',
            'paketLatihan' => 'required|exists:training_packages,id',
            'kelas' => 'required|in:Pemula,Mahir,Pro,Prestasi',
            'coach1' => 'required|exists:coaches,id',
            'password' => 'required|string|min:8|confirmed',
            'selectedSchedules' => 'required|array|min:1', 
            'selectedSchedules.*' => 'required|array|min:1',
            'selectedSchedules.*.*' => 'required|integer|exists:training_schedules,id',
        ];

        $package = TrainingPackage::find($this->paketLatihan);
        if (! $package) {
            $this->addError('paketLatihan', 'Paket latihan tidak tersedia. Silakan pilih kembali.');
            return;
        }

        $maxCoaches = str_contains(strtolower($package->name), '4x') ? 1 : 3;
        if ($maxCoaches > 1) {
            $rules['coach2'] = 'required|exists:coaches,id';
            $rules['coach3'] = 'required|exists:coaches,id';
        }

        $this->validate($rules, [
            'namaLengkap.required' => 'Mohon ketikkan nama lengkap calon atlet.',
            'noTelepon.required' => 'Mohon ketikkan nomor telepon/WhatsApp yang bisa dihubungi.',
            'noTelepon.unique' => 'Nomor telepon ini sudah terdaftar. Silakan gunakan nomor lain.',
            'pekerjaanAyah.required' => 'Mohon isi kolom pekerjaan ayah.',
            'jenisKelamin.required' => 'Mohon pilih jenis kelamin calon atlet.',
            'tanggalLahir.required' => 'Mohon isi tanggal lahir calon atlet dengan benar.',
            'paketLatihan.required' => 'Mohon pilih salah satu paket latihan.',
            'kelas.required' => 'Mohon pilih kelas (Pemula/Mahir/Pro/Prestasi).',
            'coach1.required' => 'Mohon pilih pelatih (coach) utama.',
            'coach2.required' => 'Untuk paket ini, mohon pilih pelatih ke-2.',
            'coach3.required' => 'Untuk paket ini, mohon pilih pelatih ke-3.',
            'password.required' => 'Mohon buat password untuk login nanti.',
            'password.min' => 'Password harus memiliki minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password di atas, mohon ketik ulang.',
            'selectedSchedules.required' => 'Mohon pilih minimal 1 (satu) hari dan jam latihan yang tersedia di bawah.',
        ]);

        $coachIds = array_values(array_unique(array_filter([
            (int) $this->coach1,
            $this->coach2 ? (int) $this->coach2 : null,
            $this->coach3 ? (int) $this->coach3 : null,
        ])));
        if (count($coachIds) !== $maxCoaches) {
            $this->addError('coach1', 'Jumlah pelatih harus sesuai dengan paket latihan yang dipilih.');
            return;
        }

        $activeCoachCount = Coach::whereIn('id', $coachIds)
            ->whereHas('user', fn ($query) => $query->where('active', 1))
            ->count();
        if ($activeCoachCount !== count($coachIds)) {
            $this->addError('coach1', 'Salah satu pelatih sudah tidak aktif. Silakan pilih pelatih lain.');
            return;
        }

        $seenSlots = [];
        $scheduledCoachIds = [];
        $selectedSlots = [];
        $selectedScheduleIds = [];
        foreach ($this->selectedSchedules as $day => $coaches) {
            foreach ($coaches as $coachId => $scheduleId) {
                if (! in_array((int) $coachId, $coachIds, true)) {
                    $this->addError('selectedSchedules', 'Jadwal harus berasal dari pelatih yang dipilih. Silakan pilih ulang.');
                    return;
                }
                $scheduledCoachIds[] = (int) $coachId;

                $coachId = (int) $coachId;
                $scheduleId = (int) $scheduleId;
                $slotKey = $coachId . ':' . $scheduleId;
                if (isset($seenSlots[$slotKey])) {
                    $this->addError('selectedSchedules', 'Jadwal yang sama tidak dapat dipilih lebih dari satu kali.');
                    return;
                }
                $seenSlots[$slotKey] = true;
                $selectedSlots[] = ['coach_id' => $coachId, 'schedule_id' => $scheduleId, 'day' => $day];
                $selectedScheduleIds[] = $scheduleId;
            }
        }

        $scheduleDays = DB::table('training_schedules')
            ->whereIn('id', array_unique($selectedScheduleIds))
            ->pluck('day', 'id');
        foreach ($selectedSlots as $slot) {
            $scheduleDay = $scheduleDays->get($slot['schedule_id']);
            if (! $scheduleDay || strtoupper($scheduleDay) !== strtoupper($slot['day'])) {
                $this->addError('selectedSchedules', 'Hari jadwal tidak cocok dengan pilihan. Silakan pilih ulang.');
                return;
            }
        }

        if (array_diff($coachIds, array_unique($scheduledCoachIds))) {
            $this->addError('selectedSchedules', 'Pilih minimal satu jadwal untuk setiap pelatih yang dipilih.');
            return;
        }

        try {
            DB::beginTransaction();

            // Lock selected capacity rows together, then count usage for all selected slots in one query.
            $lockedCoachSchedules = DB::table('coach_training_schedule')
                ->where(function ($query) use ($selectedSlots): void {
                    foreach ($selectedSlots as $slot) {
                        $query->orWhere(function ($slotQuery) use ($slot): void {
                            $slotQuery->where('coach_id', $slot['coach_id'])
                                ->where('training_schedule_id', $slot['schedule_id']);
                        });
                    }
                })
                ->lockForUpdate()
                ->get()
                ->keyBy(fn ($row) => $row->coach_id . ':' . $row->training_schedule_id);

            $usageBySlot = DB::table('member_schedules')
                ->join('members', 'member_schedules.member_id', '=', 'members.id')
                ->join('users', 'members.user_id', '=', 'users.id')
                ->where(function ($query) use ($selectedSlots): void {
                    foreach ($selectedSlots as $slot) {
                        $query->orWhere(function ($slotQuery) use ($slot): void {
                            $slotQuery->where('member_schedules.coach_id', $slot['coach_id'])
                                ->where('member_schedules.training_schedule_id', $slot['schedule_id']);
                        });
                    }
                })
                ->where('members.status', 'AKTIF')
                ->where('users.active', 1)
                ->groupBy('member_schedules.coach_id', 'member_schedules.training_schedule_id')
                ->selectRaw('member_schedules.coach_id, member_schedules.training_schedule_id, COUNT(*) as usage_count')
                ->get()
                ->keyBy(fn ($row) => $row->coach_id . ':' . $row->training_schedule_id);

            foreach ($selectedSlots as $slot) {
                $slotKey = $slot['coach_id'] . ':' . $slot['schedule_id'];
                $coachSchedule = $lockedCoachSchedules->get($slotKey);
                if (! $coachSchedule) {
                    throw new \RuntimeException('Jadwal yang dipilih sudah tidak tersedia.');
                }

                $used = (int) ($usageBySlot->get($slotKey)->usage_count ?? 0);
                if ($used >= $coachSchedule->quota) {
                    throw new \RuntimeException('Kuota salah satu jadwal sudah penuh. Silakan pilih jadwal lain.');
                }
            }

            // 1. Generate Email & Account
            do {
                $email = Str::slug($this->namaLengkap) . Str::lower(Str::random(8)) . '@cikampekswimming.club';
            } while (User::where('email', $email)->exists());
            $user = User::create([
                'name' => $this->namaLengkap,
                'email' => $email,
                'phone' => $this->noTelepon,
                'father_job' => $this->pekerjaanAyah,
                'gender' => strtoupper($this->jenisKelamin == 'Laki-laki' ? 'MALE' : 'FEMALE'),
                'birth_date' => $this->tanggalLahir,
                'password' => Hash::make($this->password),
                'active' => true,
            ]);
            $user->assignRole('member');

            // 2. Create Member
            $member = Member::create([
                'user_id' => $user->id,
                'training_package_id' => $this->paketLatihan,
                'status' => 'AKTIF',
                'start_date' => now(),
                'end_date' => now()->addMonth(),
            ]);

            // 3. Assign Coaches
            $member->coaches()->attach($coachIds);

            // 4. Save Selected Schedules
            foreach ($this->selectedSchedules as $day => $coaches) {
                foreach ($coaches as $coachId => $scheduleId) {
                    if ($scheduleId) {
                        DB::table('member_schedules')->insert([
                            'member_id' => $member->id,
                            'coach_id' => $coachId,
                            'training_schedule_id' => $scheduleId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            // ✅ Kirim notifikasi ke Admin/Staff
            $admins = User::role(['admin', 'staff'])->get();
            foreach ($admins as $admin) {
                \Filament\Notifications\Notification::make()
                    ->title('Member Baru Terdaftar')
                    ->body("Atlet {$this->namaLengkap} telah mendaftar melalui form publik.")
                    ->icon('heroicon-o-user-plus')
                    ->iconColor('success')
                    ->sendToDatabase($admin);
            }

            DB::commit();

            // Set data for modal
            $allCoachNames = Coach::whereIn('id', $coachIds)->get()->map(fn($c) => $c->user->name)->implode(', ');
            $this->registeredData = [
                'namaLengkap' => $this->namaLengkap,
                'noTelepon' => $this->noTelepon,
                'pekerjaanAyah' => $this->pekerjaanAyah,
                'jenisKelamin' => $this->jenisKelamin,
                'tanggalLahir' => $this->tanggalLahir,
                'paketLatihan' => TrainingPackage::find($this->paketLatihan)?->name,
                'namaCoach' => $allCoachNames,
                'waktuDaftar' => now()->format('d M Y H:i'),
            ];

            // Jangan pertahankan password di state Livewire setelah akun dibuat.
            $this->reset(['password', 'password_confirmation']);

            $this->isSuccessModalOpen = true;

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            session()->flash('error', $e instanceof \RuntimeException
                ? $e->getMessage()
                : 'Pendaftaran belum berhasil diproses. Periksa kembali data lalu coba lagi.');
        }
    }

    public function downloadPdf()
    {
        if (empty($this->registeredData)) {
            return;
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.registration-success', ['data' => $this->registeredData]);
        
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'Bukti-Pendaftaran-' . Str::slug($this->registeredData['namaLengkap']) . '.pdf');
    }

    public function redirectToLogin()
    {
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.member-registration-form');
    }
}
