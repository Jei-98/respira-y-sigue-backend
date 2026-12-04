<?php

namespace App\Mail;

use App\Models\Recordatorio;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecordatorioMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Recordatorio $recordatorio)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->recordatorio->icono.' '.$this->recordatorio->titulo.' - Respira y Sigue',
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.recordatorio');
    }
}