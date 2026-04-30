<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [

            // 📦 Products
            'view products',
            'create products',
            'edit products',
            'delete products',
            'publish products',
            'approve products',

            // 🧾 Orders
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',
            'cancel orders',
            'manage all orders',

            // 👤 Users
            'view users',
            'create users',
            'edit users',
            'delete users',
            'assign roles',

            // 💳 Payments
            'view payments',
            'manage payments',
            'refund payments',

            // 🏪 Vendors
            'view vendors',
            'approve vendors',
            'suspend vendors',

            // 📊 Reports
            'view reports',
            'export reports',

            // ⚙️ System
            'manage settings',
            'access admin panel',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $vendor = Role::firstOrCreate(['name' => 'vendor']);
        $customer = Role::firstOrCreate(['name' => 'customer']);


        $admin->syncPermissions(Permission::all());
        $vendor->syncPermissions([
            'view products',
            'create products',
            'edit products',
            'delete products',
            'publish products',
            'approve products',
            'view orders',
            'manage all orders',
            'view payments',
            'manage payments',
            'refund payments',
        ]);
        $customer->syncPermissions([
            'view products',
            'view orders',
            'view payments',
        ]);
    }
}
