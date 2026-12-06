<?php

namespace App\Mail;

use App\Models\Pedido;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketPedidoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pedido;

    public function __construct(Pedido $pedido)
    {
        $this->pedido = $pedido->load('detalles');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ticket de tu Pedido ' . $this->pedido->folio . ' - Dulce Tentación',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket_pedido',
        );
    }
}