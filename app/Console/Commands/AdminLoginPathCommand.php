<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class AdminLoginPathCommand extends Command
{
    protected $signature = 'admin:login-path {--regenerate : Generate a new secret path even if one is already configured}';

    protected $description = 'Ensure or regenerate the cryptographically secure ADMIN_LOGIN_PATH in .env';

    public function handle(): int
    {
        $envPath = base_path('.env');
        if (!file_exists($envPath)) {
            $this->error('.env file not found.');
            return self::FAILURE;
        }

        $envContent = file_get_contents($envPath);
        if ($envContent === false) {
            $this->error('Unable to read .env file.');
            return self::FAILURE;
        }

        $pattern = config('admin.login_path_pattern', '/^adm-[a-f0-9]{32}$/');
        $existing = '';
        if (preg_match('/^ADMIN_LOGIN_PATH=(.*)$/m', $envContent, $matches)) {
            $existing = ltrim(trim($matches[1], " \t\n\r\0\x0B\"'"), '/');
        }

        if (!$this->option('regenerate') && $existing !== '' && preg_match($pattern, $existing)) {
            $this->info('A valid ADMIN_LOGIN_PATH is already configured in .env. Preserving existing value.');
            return self::SUCCESS;
        }

        $newPath = 'adm-' . bin2hex(random_bytes(16));
        $line = 'ADMIN_LOGIN_PATH=' . $newPath;

        if (preg_match('/^ADMIN_LOGIN_PATH=.*$/m', $envContent)) {
            $updated = preg_replace('/^ADMIN_LOGIN_PATH=.*$/m', $line, $envContent, 1);
        } else {
            $separator = str_ends_with($envContent, "\n") ? '' : PHP_EOL;
            $updated = $envContent . $separator . $line . PHP_EOL;
        }

        if ($updated === null || file_put_contents($envPath, $updated) === false) {
            $this->error('Failed to write ADMIN_LOGIN_PATH to .env.');
            return self::FAILURE;
        }

        // Refresh cached config/routes if currently cached so previous URL is invalidated immediately
        $wasConfigCached = app()->configurationIsCached();
        $wasRouteCached = app()->routesAreCached();

        Artisan::call('config:clear');
        Artisan::call('route:clear');

        if ($wasConfigCached) {
            Artisan::call('config:cache');
        }
        if ($wasRouteCached) {
            Artisan::call('route:cache');
        }

        $this->info('ADMIN_LOGIN_PATH updated in .env.');
        $this->line('Configured Admin Login URL: ' . rtrim((string) config('app.url'), '/') . '/' . $newPath);

        return self::SUCCESS;
    }
}
