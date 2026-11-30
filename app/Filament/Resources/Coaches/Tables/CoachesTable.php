<?php

namespace App\Filament\Resources\Coaches\Tables;

use App\Filament\Widgets\AttendanceTable;
use App\Filament\Widgets\AttendanceTableFilamentCoach;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use App\Models\Coach;
use App\Models\TrainingSchedule;
use Illuminate\Support\Facades\Auth;
use App\Models\Member;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Actions\ActionGroup;
use Filament\Schemas\Components\Livewire;
use Filament\Tables\Columns\Layout\Split;
use Illuminate\Support\Facades\DB;

class CoachesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->state(function ($rowLoop, $livewire) {
                        return
                            ($livewire->getTablePage() - 1)
                            * $livewire->getTableRecordsPerPage()
                            + $rowLoop->iteration;
                    })
                    ->alignCenter()
                    ->sortable(false)
                    ->searchable(false),

                ImageColumn::make('user.photo_path')
                    ->label('Foto')
                    ->circular()
                    ->alignCenter()
                    ->imageHeight(40)
                    ->width(40)
                    ->disk('public'),

                TextColumn::make('user.name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->icon('heroicon-o-user-circle')
                    ->tooltip(fn ($state) => $state)
                    ->wrap(),

                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-envelope')
                    ->iconColor('blue')
                    ->copyable()
                    ->copyMessage('Email disalin!')
                    ->tooltip(fn ($state) => $state)
                    ->wrap(),

                TextColumn::make('user.phone')
                    ->label('Nomor Telepon')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-phone')
                    ->color('success')
                    ->copyable()
                    ->copyMessage('Nomor telepon disalin!')
                    ->tooltip(fn ($state) => $state)
                    ->wrap(),

                TextColumn::make('user.gender')
                    ->label('Gender')
                    ->badge()
                    ->alignCenter()
                    ->sortable()
                    ->color(fn (string $state): string => match ($state) {
                        'MALE' => 'blue',
                        'FEMALE' => 'pink',
                        default => 'gray',
                    }),

                TextColumn::make('user.birth_date')
                    ->label('Tgl. Lahir')
                    ->date('d M Y')
                    ->alignCenter()
                    ->sortable(),
            ])

            ->filters([
                SelectFilter::make('active')
                    ->label('Status Akun')
                    ->options([
                        1 => 'Aktif',
                        0 => 'Nonaktif',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (isset($data['value'])) {
                            $query->whereHas('user', function ($q) use ($data) {
                                $q->where('active', $data['value']);
                            });
                        }
                    }),

                SelectFilter::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'MALE' => 'Laki-laki',
                        'FEMALE' => 'Perempuan',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (isset($data['value'])) {
                            $query->whereHas('user', function ($q) use ($data) {
                                $q->where('gender', $data['value']);
                            });
                        }
                    }),
            ])

            ->recordActions([
                ActionGroup::make([
                    Action::make('lihat_kehadiran')
                        ->label('Lihat Kehadiran')
                        ->tooltip('Lihat Kehadiran Coach')
                        ->icon('heroicon-o-calendar-days')
                        ->color('info')
                        ->modalHeading(fn ($record) => 'Riwayat Kehadiran: ' . $record->user->name)
                        ->modalWidth('5xl') 
                        ->form([
                            Livewire::make(
                                AttendanceTableFilamentCoach::class,
                                fn ($record) => [
                                    'coachId' => $record->id,
                                ]
                            )
                            ->key(fn ($record) => 'attendance-table-' . $record->id)
                        ])
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup')
                        ->extraAttributes([
                            'class' => 'border border-yellow-300 text-yellow-700 bg-white hover:bg-yellow-50 rounded-lg px-3 py-2',
                        ]),

                    Action::make('viewMembers')
                        ->label('View Member')
                        ->icon('heroicon-o-users')
                        ->color('info')
                        ->modalHeading(fn ($record) => 'Member yang Di-assign')
                        ->modalDescription(fn ($record) => 'Coach: ' . ($record->name ?? '-'))
                        ->infolist(function ($record): array {
                            if ($record->members->isEmpty()) {
                                return [
                                    Section::make()
                                        ->schema([
                                            TextEntry::make('empty')
                                                ->label('')
                                                ->state('Belum ada member yang di-assign ke coach ini.')
                                                ->color('warning'),
                                        ]),
                                ];
                            }
    
                            return [
                                Section::make('Daftar Member')
                                    ->schema([
                                        RepeatableEntry::make('members')
                                            ->label('')
                                            ->schema([
                                                TextEntry::make('user.name')
                                                    ->label('Nama Member')
                                                    ->weight('bold')
                                                    ->icon('heroicon-o-user')
                                                    ->default('-'),
                                                TextEntry::make('user.email')
                                                    ->label('Email')
                                                    ->icon('heroicon-o-envelope')
                                                    ->copyable()
                                                    ->default('-'),
                                                TextEntry::make('created_at')
                                                    ->label('Bergabung Sejak')
                                                    ->icon('heroicon-o-calendar')
                                                    ->dateTime('d M Y')
                                                    ->default('-'),
                                            ])
                                            ->columns(3)
                                            ->columnSpanFull(),
                                    ])
                                    ->collapsible()
                                    ->collapsed(false),
                            ];
                        })
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup')
                        ->slideOver()
                        ->visible(fn () => Auth::user()?->hasAnyRole(['staff', 'admin', 'owner','coach'])),

                    Action::make('assignMember')
                        ->label('Atlet Binaan')
                        ->icon('heroicon-o-users')
                        ->form([
                            Select::make('members')
                                ->label('Member')
                                ->placeholder('Pilih member yang akan dihandle')
                                ->options(Member::query()
                                    ->with('user')
                                    ->get()
                                    ->mapWithKeys(function ($member) {
                                        $label = $member->user?->name ?? "Member #{$member->id}";
                                        
                                        if ($member->user?->email) {
                                            $label .= " ({$member->user->email})";
                                        }
                                    
                                        return [$member->id => $label];
                                    })
                                )
                                ->multiple()
                                ->preload()
                                ->searchable()
                                ->default(fn (Coach $record) => $record->members->pluck('id')->toArray()),
                        ])
                        ->action(function (Coach $record, array $data): void {
                            $record->members()->sync($data['members']);
                        })
                        ->visible(fn () => Auth::user()?->hasAnyRole(['staff', 'admin', 'owner'])),

                    ViewAction::make()
                        ->label('Lihat Detail')
                        ->tooltip('Lihat detail')
                        ->icon('heroicon-o-eye')
                        ->extraAttributes([
                            'class' => 'border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 rounded-lg px-3 py-2']),

                    EditAction::make()
                        ->label('Edit Coach')
                        ->tooltip('Edit coach')
                        ->icon('heroicon-o-pencil-square')
                        ->color('primary')
                        ->size('sm')
                        ->extraAttributes([
                            'class' => 'border border-blue-300 text-blue-700 bg-white hover:bg-blue-50 rounded-lg px-3 py-2'
                        ]),

                    Action::make('toggleActive')
                        ->authorize('update')
                        ->label(fn (Coach $record): string => $record->user?->active ? 'Nonaktifkan Coach' : 'Aktifkan Coach')
                        ->tooltip(fn (Coach $record): string => $record->user?->active ? 'Nonaktifkan coach tanpa menghapus riwayat' : 'Aktifkan coach')
                        ->icon(fn (Coach $record): string => $record->user?->active ? 'heroicon-o-pause-circle' : 'heroicon-o-play-circle')
                        ->color(fn (Coach $record): string => $record->user?->active ? 'warning' : 'success')
                        ->requiresConfirmation()
                        ->modalHeading(fn (Coach $record): string => $record->user?->active ? 'Nonaktifkan Coach' : 'Aktifkan Coach')
                        ->modalDescription('Riwayat jadwal, absensi, raport, dan penggajian tetap tersimpan.')
                        ->action(function (Coach $record): void {
                            DB::transaction(function () use ($record): void {
                                $record->user?->update(['active' => ! (bool) $record->user->active]);
                            });
                        })
                        ->successNotificationTitle('Status coach berhasil diperbarui')
                        ->visible(fn () => Auth::user()?->hasAnyRole(['staff', 'admin', 'owner'])),
                        
                    Action::make('assignSchedule')
                        ->label('Tambahkan Jadwal')
                        ->icon('heroicon-o-calendar-days')
                        ->form([
                            Select::make('schedules')
                                ->label('Jadwal Latihan')
                                ->placeholder('Pilih jadwal yang diajar')
                                ->options(TrainingSchedule::pluck('day', 'id')->map(function ($day, $id) {
                                    $translatedDay = match ($day) {
                                        'MONDAY' => 'Senin',
                                        'TUESDAY' => 'Selasa',
                                        'WEDNESDAY' => 'Rabu',
                                        'THURSDAY' => 'Kamis',
                                        'FRIDAY' => 'Jumat',
                                        'SATURDAY' => 'Sabtu',
                                        'SUNDAY' => 'Minggu',
                                        default => $day,
                                    };
                                    $schedule = TrainingSchedule::find($id);
                                    return "{$translatedDay} - {$schedule->time} ({$schedule->place})";
                                }))
                                ->multiple()
                                ->preload()
                                ->default(fn (Coach $record) => $record->schedules->pluck('id')->toArray()),
                        ])
                        ->action(function (Coach $record, array $data): void {
                            $record->schedules()->sync($data['schedules']);
                        })
                        ->visible(fn () => Auth::user()?->hasAnyRole(['staff', 'admin', 'owner'])),
                ])
                ->icon('heroicon-o-bars-4')
                ->label('')
                ->button()
            ])

            ->defaultSort('created_at', 'desc');
    }
}
