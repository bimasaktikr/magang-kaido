<?php

namespace App\Filament\Widgets;

use App\Models\Application;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;

class AdminLatestApplicationsWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        // Only visible to users who are NOT applicants (i.e. Admin)
        return Auth::check() && !Auth::user()->hasRole('Applicant');
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Pendaftar Terbaru')
            ->query(
                Application::query()->latest('created_at')->limit(5)
            )
            ->columns([
                TextColumn::make('student.name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('student.university.name')
                    ->label('Universitas')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('created_at')
                    ->label('Tanggal Pengajuan')
                    ->dateTime('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'diterima' => 'success',
                        'ditolak' => 'danger',
                        'diproses' => 'warning',
                        'hold' => 'info',
                        default => 'secondary',
                    }),
            ])
            ->paginated(false)
            ->recordUrl(
                fn (Application $record): string => ApplicationResource::getUrl('edit', ['record' => $record]),
            );
    }
}
