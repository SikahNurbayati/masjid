<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\UserRole;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreatePanelUserCommand extends Command
{
    protected $signature = 'masjid:create-panel-user
                            {email : Alamat email login}
                            {--name= : Nama tampilan}
                            {--password= : Kata sandi (min. 8 karakter)}
                            {--role=cms : Peran: admin, konten manajemen (cms), finance}';

    protected $description = 'Buat akun panel admin (konten manajemen, keuangan, atau administrator penuh).';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $role = strtolower(trim((string) $this->option('role')));
        $name = trim((string) ($this->option('name') ?: 'Pengguna Panel'));
        $password = (string) ($this->option('password') ?: $this->secret('Kata sandi'));

        $validator = Validator::make(
            compact('email', 'name', 'password', 'role'),
            [
                'email' => ['required', 'email', 'max:255'],
                'name' => ['required', 'string', 'max:255'],
                'password' => ['required', 'string', 'min:8'],
                'role' => ['required', Rule::in(UserRole::panelRoles())],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => $role,
            ],
        );

        $this->info(sprintf(
            'Akun %s (%s) disimpan. Peran: %s',
            $user->email,
            $user->name,
            UserRole::labels()[$role] ?? $role,
        ));

        return self::SUCCESS;
    }
}
