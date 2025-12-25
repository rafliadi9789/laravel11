<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\PemeriksaanHarian;

class PemeriksaanMemerlukanVerifikasi extends Notification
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
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $pemeriksaan = $this->pemeriksaanHarian;
        $url = route('teknisi.verifikasi.edit', $pemeriksaan->pemeriksaanID);

        return (new MailMessage)
                    ->subject('Tugas Verifikasi Baru untuk Mesin: ' . $pemeriksaan->mesin->namaMesin)
                    ->greeting('Halo, ' . $notifiable->name . '!')
                    ->line('Sebuah inspeksi dari operator menemukan temuan dan memerlukan verifikasi Anda.')
                    ->line('**Detail Inspeksi:**')
                    ->line('**Mesin:** ' . $pemeriksaan->mesin->namaMesin . ' (' . $pemeriksaan->mesin->kodeMesin . ')')
                    ->line('**Lokasi:** ' . $pemeriksaan->mesin->lokasiMesin->namaLokasi)
                    ->line('**Operator Pelapor:** ' . $pemeriksaan->operator->name)
                    ->line('**Waktu Input:** ' . $pemeriksaan->tanggalInput->isoFormat('dddd, D MMMM YYYY, HH:mm'))
                    ->action('Verifikasi Sekarang', $url)
                    ->line('Mohon untuk segera ditindaklanjuti.');
    }

     public function toArray(object $notifiable): array
    {
        $pemeriksaan = $this->pemeriksaanHarian;

        return [
            'message' => 'Tugas verifikasi baru untuk mesin: ' . $pemeriksaan->mesin->namaMesin,
            'url' => route('teknisi.verifikasi.edit', $pemeriksaan->pemeriksaanID),
            'icon' => 'clipboard-document-check' 
        ];
    }
}