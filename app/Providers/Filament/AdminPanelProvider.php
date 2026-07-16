<?php

namespace App\Providers\Filament;

use App\Filament\Pages\ApplicationDocuments;
use App\Filament\Pages\BulkSetWorkMode;
use App\Filament\Pages\BulkWorkMode;
use App\Filament\Pages\Login;
use App\Models\Student;
use App\Models\User;
use App\Settings\KaidoSetting;
use Filament\Http\Middleware\Authenticate;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin;
use DutchCodingCompany\FilamentSocialite\Provider;
use Filament\Forms\Components\FileUpload;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Hasnayeen\Themes\Http\Middleware\SetTheme;
use Hasnayeen\Themes\ThemesPlugin;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Jeffgreco13\FilamentBreezy\BreezyCore;
use Rupadana\ApiService\ApiServicePlugin;

use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\Filament\Widgets\ApplicationStatusWidget;

class AdminPanelProvider extends PanelProvider
{
    private ?KaidoSetting $settings = null;
    //constructor
    public function __construct()
    {
        //this is feels bad but this is the solution that i can think for now :D
        // Check if settings table exists first
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $this->settings = app(KaidoSetting::class);
            }
        } catch (\Exception $e) {
            $this->settings = null;
        }
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('app')
            ->when($this->settings->login_enabled ?? true, fn($panel) => $panel->login(Login::class))
            ->when($this->settings->registration_enabled ?? true, fn($panel) => $panel->registration(\App\Filament\Pages\Auth\CustomRegister::class))
            ->when($this->settings->password_reset_enabled ?? true, fn($panel) => $panel->passwordReset())
            ->colors([
                'primary' => Color::Orange,
            ])
            // ->visible(fn () => auth()->check() && !auth()->user()->hasRole('Applicant'))
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \App\Filament\Pages\Dashboard::class,
                BulkWorkMode::class,
                ApplicationDocuments::class,
                \App\Filament\Pages\ApplyIntern::class, // Menambahkan halaman form pendaftaran magang
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\AdminStatsWidget::class,
                ApplicationStatusWidget::class,
                \App\Filament\Widgets\AdminLatestApplicationsWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->sidebarCollapsibleOnDesktop(true)
            ->authMiddleware([
                Authenticate::class,
            ])
            ->middleware([
                SetTheme::class
            ])
            ->plugins(
                $this->getPlugins()
            )
            ->databaseNotifications()
            ->navigationGroups([
                NavigationGroup::make('Internship')
                    ->label('Internship')
                    ->icon('heroicon-o-academic-cap')
                    ->collapsed(),
                NavigationGroup::make('Universitas')
                    ->label('Universitas')
                    ->icon('heroicon-o-building-library')
                    ->collapsed(),
                NavigationGroup::make('Office')
                    ->label('Office')
                    ->icon('heroicon-o-building-library')
                    ->collapsed(),
                NavigationGroup::make('Master')
                    ->label('Master')
                    ->icon('heroicon-o-window')
                    ->collapsed(),
                NavigationGroup::make('user')
                    ->label('User')
                    ->icon('heroicon-o-user-group')
                    ->collapsed(),
                NavigationGroup::make('settings')
                    ->label('Settings')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->collapsed(),
                NavigationGroup::make('Filament Shield')
                    ->label('Filament Shield')
                    ->icon('heroicon-o-shield-check')
                    ->collapsed(),
                ])
            ;

    }

    private function getPlugins(): array
    {
        $plugins = [
            ThemesPlugin::make(),
            FilamentShieldPlugin::make(),
            ApiServicePlugin::make(),
            BreezyCore::make()
                ->myProfile(
                    shouldRegisterUserMenu: true, // Sets the 'account' link in the panel User Menu (default = true)
                    shouldRegisterNavigation: false, // Adds a main navigation item for the My Profile page (default = false)
                    navigationGroup: 'Settings', // Sets the navigation group for the My Profile page (default = null)
                    hasAvatars: true, // Enables the avatar upload form component (default = false)
                    slug: 'my-profile'
                )
                ->avatarUploadComponent(fn($fileUpload) => $fileUpload->disableLabel())
                // OR, replace with your own component
                ->avatarUploadComponent(
                    fn() => FileUpload::make('avatar_url')
                        ->image()
                        ->disk('public')
                )
                ->enableTwoFactorAuthentication(),
        ];

        if ($this->settings->sso_enabled ?? true) {
            $plugins[] =
                FilamentSocialitePlugin::make()
                ->providers([
                    Provider::make('google')
                        ->label('Google')
                        ->icon('fab-google')
                        ->color(Color::hex('#2f2a6b'))
                        ->outlined(true)
                        ->stateless(false)
                ])
                ->registration(true)
                ->createUserUsing(function (string $provider, SocialiteUserContract $oauthUser, FilamentSocialitePlugin $plugin) {
                    $settings = app(\App\Settings\KaidoSetting::class);
                    $user = User::where('email', $oauthUser->getEmail())->first();

                    if (!$user) {
                        // Jika user belum ada (baru) dan pendaftaran ditutup, tolak!
                        if (!($settings->registration_enabled ?? true)) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                'email' => 'Maaf, pendaftaran magang saat ini sedang ditutup.'
                            ]);
                        }
                        
                        $user = new User();
                        $user->email = $oauthUser->getEmail();
                    }

                    $user->name = $oauthUser->getName();
                    $user->email_verified_at = now();
                    $user->save();

                    if (!$user->hasRole('Applicant')) {
                        $user->assignRole('Applicant');
                    }

                    Log::debug('User after save:', [
                        'is_authenticatable' => $user instanceof Authenticatable,
                        'class' => get_class($user),
                    ]);

                    return $user;
                })
                ;
        }
        return $plugins;
    }
}
