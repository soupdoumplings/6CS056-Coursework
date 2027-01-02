<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CheckDatabase extends Command
{
    protected $signature = 'aurea:check-database';

    protected $description = 'Check the configured MySQL connection and authentication schema without changing data';

    public function handle(): int
    {
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");

        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            $this->error('Configure a MySQL connection in .env, then run php artisan config:clear.');

            return self::FAILURE;
        }

        try {
            DB::connection()->getPdo();
            $required = ['users', 'sessions', 'cache', 'cache_locks'];
            $missing = array_filter($required, fn (string $table): bool => ! Schema::hasTable($table));
            $hasUserColumns = Schema::hasTable('users')
                && Schema::hasColumns('users', ['id', 'name', 'email', 'password', 'role', 'remember_token']);

            if ($missing || ! $hasUserColumns) {
                $this->warn('Connection works; authentication migrations are incomplete. Run php artisan migrate.');

                return self::FAILURE;
            }
        } catch (Throwable) {
            // Do not print connection strings or credentials in terminal output.
            $this->error('Could not verify the database. Check the MySQL service, pdo_mysql, .env and schema permissions.');

            return self::FAILURE;
        }

        $this->info('MySQL connection and authentication schema are ready.');

        return self::SUCCESS;
    }
}
