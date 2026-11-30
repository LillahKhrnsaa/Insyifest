<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): User {
            $role = $record->member()->exists()
                ? 'member'
                : ($record->coach()->exists() ? 'coach' : ($data['role'] ?? $record->roles()->first()?->name));
            unset($data['role']);

            $record->update($data);
            if ($role) {
                $record->syncRoles([$role]);
            }

            return $record;
        });
    }
}
