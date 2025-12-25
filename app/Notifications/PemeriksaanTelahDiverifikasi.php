<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\PemeriksaanHarian;

class PemeriksaanTelahDiverifikasi extends Notification
{
    use Queueable;

    protected $pemeriksaanHarian;

    /**
     * Create a new notification instance.
     */
    public function __construct(PemeriksaanHarian $pemeriksaanHarian)
    {
        $this->pemeriksaanHarian = $pemeriksaanHarian;
    }

    /**
     * Get the notification's delivery channels.
     * Kita hanya akan gunakan 'database' untuk notifikasi internal ini agar tidak terlalu ramai di email.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     * Data ini yang akan disimpan di database.
     */
    public function toArray(object $notifiable): array
    {
        $pemeriksaan = $this->pemeriksaanHarian;
        $teknisiName = $pemeriksaan->teknisi->name ?? 'Teknisi';
        $statusVerifikasi = $pemeriksaan->statusVerifikasi;
        
        return [
            'message' => "Inspeksi Anda untuk mesin {$pemeriksaan->mesin->namaMesin} telah diverifikasi oleh {$teknisiName} dengan status '{$statusVerifikasi}'.",
            'url' => route('operator.inspeksi.detailRiwayat', $pemeriksaan->pemeriksaanID),
            'icon' => 'check-badge' 
        ];
    }
}