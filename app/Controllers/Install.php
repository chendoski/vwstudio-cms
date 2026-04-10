<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Install extends Controller
{
    public function index()
    {
        return view('install/index', [
            'phpVersion' => PHP_VERSION,
        ]);
    }

    public function run()
    {
        // Very lightweight installer: expects .env already configured.
        // It will attempt to connect to DB and run migrations via internal command call.
        // For production, you'd add more robust validation + filesystem checks.

        try {
            $db = Database::connect();
            $db->query('SELECT 1');
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setBody('DB connection failed: ' . esc($e->getMessage()));
        }

        // Run migrations & seeds using Spark programmatically
        try {
            // Migrate
            $migrate = service('migrations');
            $migrate->latest();

            // Seed auth/streams
            $seeder = Database::seeder();
            $seeder->call('App\\Database\\Seeds\\AuthSeeder');
            $seeder->call('App\\Database\\Seeds\\StreamsSeeder');
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setBody('Install failed: ' . esc($e->getMessage()));
        }

        return redirect()->to('/admin/login')->with('success', 'Install complete. Login with username admin and password admin123! (change after login).');
}
}
