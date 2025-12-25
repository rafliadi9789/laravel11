<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\LaporanKerusakan; // Import model LaporanKerusakan

class LaporanKerusakanBaru extends Notification
{
    use Queueable;

    protected $laporanKerusakan;

    /**
     * Create a new notification instance.
     */
    public function __construct(LaporanKerusakan $laporanKerusakan)
    {
        $this->laporanKerusakan = $laporanKerusakan;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database']; // Kita hanya akan mengirim via email untuk saat ini
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $laporan = $this->laporanKerusakan;
        $url = route('me.laporanKerusakan.show', $laporan->laporanID);

        return (new MailMessage)
                    ->subject('Laporan Kerusakan Baru untuk Mesin: ' . $laporan->mesin->namaMesin)
                    ->greeting('Halo, ' . $notifiable->name . '!')
                    ->line('Sebuah laporan kerusakan baru telah dibuat dan membutuhkan perhatian Anda.')
                    ->line('**Detail Laporan:**')
                    ->line('**Mesin:** ' . $laporan->mesin->namaMesin . ' (' . $laporan->mesin->kodeMesin . ')')
                    ->line('**Lokasi:** ' . $laporan->mesin->lokasiMesin->namaLokasi)
                    ->line('**Pelapor:** ' . $laporan->pelapor->name)
                    ->line('**Deskripsi:** ' . $laporan->deskripsiKerusakan)
                    ->action('Lihat Detail Laporan', $url)
                    ->line('Terima kasih atas perhatian Anda.');
    }
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Laporan kerusakan baru untuk mesin: ' . $this->laporanKerusakan->mesin->namaMesin,
            'url' => route('me.laporanKerusakan.show', $this->laporanKerusakan->laporanID),
            'icon' => 'bug-ant' // Nama ikon (misalnya dari Heroicons) untuk ditampilkan di dropdown
        ];
    }
}