<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Log;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Gate::define('permission', function ($user, $permission) {
        //     $roleResources = $user->xin_user_role->role_resources ?? '';

        //     dd($permission);
        //     $permissions = $roleResources
        //         ? explode(',', $roleResources)
        //         : [];

        //     Log::info('Checking permission', ['permission' => $permission, 'role_resources' => $permissions]);
        //     return in_array($permission, $permissions);
        // });

        Gate::define('permission', function ($user, ...$permissions) {

            if ($user->id == 1) {
                return true; // Grant all permissions to user with ID 1
            }

            $roleResources = $user->user_access->role_resources ?? '';
            $userPermissions = $roleResources ? explode(',', $roleResources) : [];

            foreach ($permissions as $permission) {

                if (in_array($permission, $userPermissions)) {
                    return true;
                }
            }

            return false;
        });
    }
}
