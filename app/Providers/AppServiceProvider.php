<?php

namespace App\Providers;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Access\TerritoryTree;
use App\Domain\Identity\PopulationContract;
use App\Domain\Identity\PopulationFieldMapper;
use App\Domain\Identity\PopulationProvider;
use App\Domain\Identity\SmartkampungPopulationProvider;
use App\Domain\Identity\SmartkampungResidentParser;
use App\Domain\Identity\UnconfirmedPopulationProvider;
use App\Domain\Reporting\ActiveProjection;
use App\Domain\Reporting\OutboxDispatcher;
use App\Domain\Reporting\QueueOutboxDispatcher;
use App\Listeners\RecordAuthentication;
use App\Models\AccessAssignment;
use App\Models\ExportFile;
use App\Models\InternalRespondent;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PopulationProvider::class, function ($app): PopulationProvider {
            $contract = PopulationContract::fromConfig(config('smartkampung'));

            if (! $contract->isWireConfirmed()) {
                return new UnconfirmedPopulationProvider;
            }

            return new SmartkampungPopulationProvider(
                $contract,
                $app->make(PopulationFieldMapper::class),
                $app->make(SmartkampungResidentParser::class),
            );
        });

        $this->app->bind(OutboxDispatcher::class, QueueOutboxDispatcher::class);
        $this->app->singleton(EffectiveAccess::class);
        $this->app->singleton(TerritoryTree::class);
        $this->app->singleton(ActiveProjection::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Login::class, [RecordAuthentication::class, 'login']);
        Event::listen(Failed::class, [RecordAuthentication::class, 'failed']);
        Event::listen(Logout::class, [RecordAuthentication::class, 'logout']);

        $this->configureDefaults();
        $this->configureRouteBindings();
    }

    protected function configureRouteBindings(): void
    {
        Route::bind('assignment', fn (string $id) => AccessAssignment::query()->findOrFail($id));
        Route::bind('role', fn (string $id) => Role::query()->where('guard_name', 'web')->findOrFail($id));
        Route::bind('export', fn (string $id) => ExportFile::query()->findOrFail($id));
        Route::bind('respondent', fn (string $id) => InternalRespondent::query()->findOrFail($id));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
