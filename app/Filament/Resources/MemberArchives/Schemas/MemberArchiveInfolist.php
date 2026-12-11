<?php

namespace App\Filament\Resources\MemberArchives\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberArchiveInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Arsip Atlet')
                    ->schema([
                        TextEntry::make('archive_period')->label('Periode'),
                        TextEntry::make('name')->label('Nama Atlet'),
                        TextEntry::make('email')->label('Email'),
                        TextEntry::make('phone')->label('No. HP'),
                        TextEntry::make('training_package_name')->label('Paket Latihan'),
                        TextEntry::make('status')->label('Status Terakhir'),
                        TextEntry::make('start_date')->label('Tanggal Mulai')->date(),
                        TextEntry::make('end_date')->label('Tanggal Berakhir')->date(),
                        TextEntry::make('created_at')->label('Waktu Arsip')->dateTime(),
                    ])->columns(2)
            ]);
    }
}
