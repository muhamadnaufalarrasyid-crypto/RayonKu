<?php

namespace App\Mail;

use App\Models\LaporanOrangTua;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class LaporanPerkembanganMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public LaporanOrangTua $laporan,
        public array $summaryData = [],
    ) {}

    public function envelope(): Envelope
    {
        $periode = $this->laporan->bulan_tahun->translatedFormat('F Y');

        return new Envelope(
            subject: "Laporan Perkembangan Siswa ({$this->laporan->siswa->nama}) - {$periode}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.laporan-perkembangan',
        );
    }

    public function attachments(): array
    {
        if ($this->laporan->file_pdf_path && Storage::disk('local')->exists($this->laporan->file_pdf_path)) {
            return [
                Attachment::fromStorageDisk('local', $this->laporan->file_pdf_path)
                    ->as("Rapor-{$this->laporan->siswa->nis}-{$this->laporan->bulan_tahun->format('Y-m')}.pdf")
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
