<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class MakeAdmin extends BaseCommand
{
    protected $group       = 'Streams';
    protected $name        = 'streams:make-admin';
    protected $description = 'Create an admin user (Shield) and mark as admin (placeholder).';

    public function run(array $params)
    {
        $email = $params[0] ?? null;
        $name  = $params[1] ?? null;
        $pass  = $params[2] ?? null;

        if (!$email || !$name || !$pass) {
            CLI::write('Usage: php spark streams:make-admin you@example.com "Name" "Password"', 'yellow');
            return;
        }

        // Requires Shield installed/published.
        $users = auth()->getProvider();

        $user = new \CodeIgniter\Shield\Entities\User([
            'username' => $email,
            'email'    => $email,
        ]);
        $user->setPassword($pass);

        $users->save($user);

        // TODO: add group/role assignment (Shield groups) when you decide your permission model.
        CLI::write("Created user: {$email}", 'green');
    }
}
