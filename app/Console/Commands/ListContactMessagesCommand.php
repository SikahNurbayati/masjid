<?php

namespace App\Console\Commands;

use App\Models\ContactMessage;
use Illuminate\Console\Command;

class ListContactMessagesCommand extends Command
{
    protected $signature = 'contact:list {--limit=10 : Jumlah baris terbaru}';

    protected $description = 'Tampilkan pesan kontak terbaru dari database yang dipakai aplikasi';

    public function handle(): int
    {
        $database = (string) config('database.connections.'.config('database.default').'.database');

        $this->info('Database: '.$database);
        $this->info('Tabel: contact_messages');
        $this->newLine();

        $messages = ContactMessage::query()
            ->latest('id')
            ->limit((int) $this->option('limit'))
            ->get(['id', 'name', 'email', 'message', 'created_at']);

        if ($messages->isEmpty()) {
            $this->warn('Belum ada pesan kontak di database ini.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Niterima', 'Nama', 'Email', 'Pesan'],
            $messages->map(fn (ContactMessage $message): array => [
                $message->id,
                $message->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '—',
                $message->name,
                $message->email,
                str($message->message)->limit(60)->toString(),
            ]),
        );

        return self::SUCCESS;
    }
}
