<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;
use App\Models\GroupModel;
use App\Models\UserGroupModel;

class AuthSeeder extends Seeder
{
    public function run()
    {
        $users = new UserModel();
        $groups = new GroupModel();
        $userGroups = new UserGroupModel();

        $adminGroup = $groups->where('name', 'admin')->first();
        if (! $adminGroup) {
            $groups->insert([
                'slug' => 'admin',
                'name' => 'Administrators',
                'description' => 'Full access to admin area.',
            ]);
            $adminGroup = $groups->where('name', 'admin')->first();
        }

        if ($users->countAllResults() === 0) {
            $users->insert([
                'email' => 'admin@vwstudio.tech',
                'username' => 'admin',
                'display_name' => 'Administrator',
                'password_hash' => password_hash('admin123!', PASSWORD_DEFAULT),
                'is_active' => 1,
            ]);

            $admin = $users->where('username', 'admin')->first();
            if ($admin && $adminGroup) {
                $userGroups->insert([
                    'user_id' => $admin['id'],
                    'group_id' => $adminGroup['id'],
                ]);
            }
        }
    }
}
