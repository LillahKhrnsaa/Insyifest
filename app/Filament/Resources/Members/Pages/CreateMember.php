<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Models\Member;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data): Member {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'father_job' => $data['father_job'],
                'birth_date' => $data['birth_date'],
                'gender' => $data['gender'],
                'password' => Hash::make($data['password']),
                'photo_path' => $data['photo_path'] ?? null,
                'active' => ($data['status'] ?? 'AKTIF') === 'AKTIF' && (bool) ($data['active'] ?? true),
            ];

            $user = User::create($userData);
            // Role akun member ditetapkan oleh alur ini, bukan oleh nilai hidden dari browser.
            $user->syncRoles(['member']);

            return Member::create([
                'user_id' => $user->id,
                'training_package_id' => $data['training_package_id'],
                'status' => $data['status'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'] ?? null,
            ]);
        });
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Member baru berhasil ditambahkan!';
    }
}
