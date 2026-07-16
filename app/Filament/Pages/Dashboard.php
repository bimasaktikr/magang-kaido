<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\ApplicationStatusWidget;

class Dashboard extends BaseDashboard
{
    // Menggunakan default widget dari AdminPanelProvider

    public function mount()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user && $user->hasRole('Applicant')) {
            $student = \App\Models\Student::where('user_id', $user->id)->first();
            $hasApplication = false;
            
            if ($student) {
                $hasApplication = \App\Models\Application::where('student_id', $student->id)->exists();
            }
            
            if (!$hasApplication) {
                $this->redirectRoute('filament.admin.pages.apply-intern');
            }
        }
    }
}
