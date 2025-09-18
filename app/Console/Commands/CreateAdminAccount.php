<?php

namespace App\Console\Commands;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminAccount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:admin-account-create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Admin Accounts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Role::truncate();

        // $role = Role::create([
        //     'name' => 'Super Admin',
        //     'slug' => Role::SUPER_ADMIN_SLUG,
        // ]);

        // $role->syncPermissions(Permission::all()->pluck('slug')->toArray());

        $accounts = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => 'Password1!'
            ],
            [
                'name' => 'Staff',
                'email' => 'staff@gmail.com',
                'password' => 'Password'
            ]
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    // 'role_id' => $role_id
                ]
            );
            // $this->createOrUpdateUser($account['name'], $account['email'], $account['password'], $role->id);
        }
    }


    private function createOrUpdateUser($name, $email, $password, $role_id)
    {
        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role_id' => $role_id
            ]
        );
    }
}
