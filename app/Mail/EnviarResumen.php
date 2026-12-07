<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnviarResumen extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Collection<int, \App\Models\Transaccion>  $gastos
     */
    public function __construct(
        public User $user,
        public Collection $gastos,
        public string $totalFormateado,
        public string $etiquetaMes,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Resumen de gastos - {$this->etiquetaMes}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.enviarResumen',
        );
    }
}