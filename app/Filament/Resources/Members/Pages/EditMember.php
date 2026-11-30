<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ambil data dari relasi 'user' untuk mengisi form
        $user = $this->record->user;
        
        if ($user) {
            $data['name'] = $user->name;
            $data['email'] = $user->email;
            $data['phone'] = $user->phone;
            $data['father_job'] = $user->father_job;
            $data['birth_date'] = $user->birth_date;
            $data['gender'] = $user->gender;
            $data['photo_path'] = $user->photo_path;
            $data['active'] = $user->active;
            $data['role'] = 'member';
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = $this->record->user;
        
        // VALIDASI MANUAL EMAIL UNIK (mengabaikan user saat ini)
        if ($user && $data['email'] !== $user->email) {
            $this->validate([
                'data.email' => [
                    'required', 'email',
                    Rule::unique('users', 'email')->ignore($user->id),
                ],
            ], ['data.email.unique' => 'Alamat email ini sudah digunakan.']);
        }
        
        // VALIDASI MANUAL NOMOR TELEPON UNIK (mengabaikan user saat ini)
        if ($user && $data['phone'] !== $user->phone) {
            $this->validate([
                'data.phone' => [
                    'required',
                    Rule::unique('users', 'phone')->ignore($user->id),
                ],
            ], ['data.phone.unique' => 'Nomor telepon ini sudah digunakan.']);
        }
        
        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $user = $record->user;
            if (! $user) {
                throw new \RuntimeException('Akun pengguna untuk member ini tidak ditemukan.');
            }

            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'father_job' => $data['father_job'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'gender' => $data['gender'],
                'photo_path' => $data['photo_path'] ?? null,
                'active' => ($data['status'] ?? $record->status) === 'AKTIF' && (bool) ($data['active'] ?? true),
            ];

            if (! empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $user->update($userData);
            $user->syncRoles(['member']);

            $record->update([
                'training_package_id' => $data['training_package_id'],
                'status' => $data['status'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'] ?? null,
            ]);

            return $record;
        });
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Data member berhasil diupdate!';
    }
}
