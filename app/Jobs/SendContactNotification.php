<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    // Jumlah percobaan maksimal sebelum job masuk ke tabel failed_jobs.
    public int $tries = 2;

    /**
     * Create a new job instance.
     */
    public function __construct(public Contact $contact) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Toggle simulasi gagal untuk pengujian failed job (default false).
        if (env('QUEUE_SIMULATE_FAIL', false)) {
            throw new \Exception('Simulasi gagal');
        }

        // Simulasi proses notifikasi yang lambat di belakang layar.
        sleep(3);

        // Catat log sebagai bukti job notifikasi berhasil dijalankan.
        Log::info("Pesan baru dari {$this->contact->name}", [
            'contact_id' => $this->contact->id,
        ]);
    }

    /**
     * Tangani job yang gagal setelah melewati batas percobaan.
     */
    public function failed(Throwable $e): void
    {
        // Catat pesan error beserta ID contact ke log Laravel.
        Log::error('Job gagal: '.$e->getMessage(), [
            'contact_id' => $this->contact->id,
        ]);
    }
}
