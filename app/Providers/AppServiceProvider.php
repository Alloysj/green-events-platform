<?php

namespace App\Providers;

use App\Events\ApprovalRecorded;
use App\Events\ReportPublished;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Contracts\Role as RoleContract;
use Spatie\Permission\Events\RoleAttached;
use Spatie\Permission\Events\RoleDetached;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            app(AuditLogger::class)->log('auth.login', [
                'guard' => $event->guard,
            ], $event->user);
        });

        Event::listen(Logout::class, function (Logout $event): void {
            app(AuditLogger::class)->log('auth.logout', [
                'guard' => $event->guard,
            ], $event->user);

            if (\App\Demo\DemoMode::enabled()) {
                app(\App\Demo\DemoStateStore::class)->forget();
            }
        });

        // spatie/laravel-permission v6 fires RoleAttached / RoleDetached (when
        // permission.events_enabled is true). The payload is the model plus
        // $rolesOrIds, which HasRoles passes as an array of role ids.
        Event::listen(RoleAttached::class, function (RoleAttached $event): void {
            $this->logRoleChange('role.assigned', $event->model, $event->rolesOrIds);
        });

        Event::listen(RoleDetached::class, function (RoleDetached $event): void {
            $this->logRoleChange('role.removed', $event->model, $event->rolesOrIds);
        });

        Event::listen(ApprovalRecorded::class, function (ApprovalRecorded $event): void {
            app(AuditLogger::class)->log('approval.recorded', $event->metadata, $event->user);
        });

        Event::listen(ReportPublished::class, function (ReportPublished $event): void {
            app(AuditLogger::class)->log('report.published', $event->metadata, $event->user);
        });
    }

    private function logRoleChange(string $event, Model $model, mixed $rolesOrIds): void
    {
        $actor = $model instanceof User ? $model : null;

        foreach ($this->resolveRoleNames($rolesOrIds) as $roleName) {
            app(AuditLogger::class)->log($event, [
                'role' => $roleName,
                'subject_id' => $model->getKey(),
                'subject_type' => $model::class,
            ], $actor);
        }
    }

    /**
     * Normalise the Spatie event payload (role ids, role models, or names) into role names.
     *
     * @return array<int, string|null>
     */
    private function resolveRoleNames(mixed $rolesOrIds): array
    {
        if ($rolesOrIds instanceof Collection) {
            $items = $rolesOrIds->all();
        } elseif (is_array($rolesOrIds)) {
            $items = $rolesOrIds;
        } else {
            $items = [$rolesOrIds];
        }

        $names = [];
        $ids = [];

        foreach ($items as $item) {
            if ($item instanceof RoleContract) {
                $names[] = $item->name;
            } elseif (is_int($item) || (is_string($item) && ctype_digit($item))) {
                $ids[] = $item;
            } elseif (is_string($item) && $item !== '') {
                // Could be a role name or a non-numeric (e.g. UUID) key.
                $ids[] = $item;
                $names[] = $item;
            }
        }

        if ($ids !== []) {
            $role = new Role();
            $found = Role::query()
                ->whereIn($role->getKeyName(), $ids)
                ->pluck('name')
                ->all();

            // Drop raw ids that were only placeholders, keep resolved names.
            $names = array_values(array_diff($names, array_map('strval', $ids)));
            $names = array_merge($names, $found);

            // Non-numeric keys that were actually role names stay as names.
            foreach ($ids as $id) {
                if (is_string($id) && ! ctype_digit($id) && ! in_array($id, $found, true)) {
                    $names[] = $id;
                }
            }
        }

        $names = array_values(array_unique($names));

        return $names === [] ? [null] : $names;
    }
}
