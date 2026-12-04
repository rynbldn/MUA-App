<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('pemilik:atur {username} {--nama=Pemilik}', function (string $username) {
    $password = $this->secret('Password baru');
    if (strlen((string) $password) < 8) {
        $this->error('Password minimal 8 karakter.');

        return 1;
    }

    $user = User::query()->updateOrCreate(
        ['username' => $username],
        ['name' => $this->option('nama'), 'password' => $password],
    );

    $this->info("Akun {$user->username} siap dipakai.");
})->purpose('Buat akun Pemilik atau reset password-nya');

Schedule::command('backup:clean')->dailyAt('01:30');
Schedule::command('backup:run')->dailyAt('02:00');
