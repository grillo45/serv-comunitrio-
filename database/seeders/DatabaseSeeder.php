<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Resetear el caché de permisos.
        // Esto es necesario para que los permisos se registren correctamente.
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Crear permisos.
        // Puedes crear permisos específicos para tu aplicación aquí.
        // Permission::create(['name' => 'edit articles']);
        // Permission::create(['name' => 'delete articles']);

        // 3. Crear roles.
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleUser = Role::create(['name' => 'user']);

        // 4. Crear un usuario de prueba (admin).
        // Si no existe, lo crea.
        $user = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        // 5. Asignar el rol de 'admin' al usuario.
        $user->assignRole($roleAdmin);

        // Opcional: crea un usuario regular de prueba
        $user2 = User::firstOrCreate(
            ['username' => 'user'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
            ]
        );

        // Asigna el rol de 'user' al usuario regular
        $user2->assignRole($roleUser);
    }
}
