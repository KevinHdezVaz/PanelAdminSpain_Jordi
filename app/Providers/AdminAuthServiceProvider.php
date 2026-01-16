<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class AdminAuthServiceProvider extends ServiceProvider
{
    /**
     * Credenciales del administrador
     */
    private array $adminCredentials = [
        'email' => 'admin@finara.com',
        'password' => 'finara2025',
        'name' => 'Administrador'
    ];

    public function register()
    {
        // Registrar un user provider personalizado
        Auth::provider('admin-provider', function ($app, array $config) {
            return new class($this->adminCredentials) implements \Illuminate\Contracts\Auth\UserProvider {
                private array $adminCredentials;

                public function __construct(array $adminCredentials)
                {
                    $this->adminCredentials = $adminCredentials;
                }

                public function retrieveById($identifier)
                {
                    if ($identifier === $this->adminCredentials['email']) {
                        return $this->createAdminUser();
                    }
                    return null;
                }

                public function retrieveByToken($identifier, $token)
                {
                    return null;
                }

                public function updateRememberToken(\Illuminate\Contracts\Auth\Authenticatable $user, $token)
                {
                    // No implementado para admin sin base de datos
                }

                public function retrieveByCredentials(array $credentials)
                {
                    if (isset($credentials['email']) &&
                        $credentials['email'] === $this->adminCredentials['email']) {
                        return $this->createAdminUser();
                    }
                    return null;
                }

                public function validateCredentials(\Illuminate\Contracts\Auth\Authenticatable $user, array $credentials)
                {
                    return isset($credentials['password']) &&
                        $credentials['password'] === $this->adminCredentials['password'];
                }

                public function rehashPasswordIfRequired(\Illuminate\Contracts\Auth\Authenticatable $user, array $credentials, bool $force = false)
                {
                    // No implementado
                }

                private function createAdminUser()
                {
                    $admin = new Admin();
                    $admin->id = 1;
                    $admin->name = $this->adminCredentials['name'];
                    $admin->email = $this->adminCredentials['email'];
                    $admin->email_verified_at = now();
                    $admin->created_at = now();
                    $admin->updated_at = now();
                    $admin->exists = true;

                    return $admin;
                }
            };
        });
    }

    public function boot()
    {
        //
    }
}
