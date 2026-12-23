<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SetAdminRole extends Command
{
    protected $signature = 'admin:role {email : Alamat email akun yang sudah terdaftar} {action : grant atau revoke}';

    protected $description = 'Memberi atau mencabut akses dasbor admin untuk akun pengguna';

    public function handle(): int
    {
        $action = $this->argument('action');

        if (! in_array($action, ['grant', 'revoke'], true)) {
            $this->error('Aksi harus berupa grant atau revoke.');

            return self::INVALID;
        }

        $email = Str::lower(trim($this->argument('email')));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user) {
            $this->error('Akun dengan alamat email tersebut tidak ditemukan.');

            return self::FAILURE;
        }

        $user->is_admin = $action === 'grant';
        $user->save();

        $this->info($action === 'grant'
            ? "Akses admin diberikan kepada {$user->email}."
            : "Akses admin dicabut dari {$user->email}.");

        return self::SUCCESS;
    }
}
