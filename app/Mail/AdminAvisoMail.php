<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminAvisoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $usuario;
    public $asunto;
    public $mensaje;

    /**
     * Create a new message instance.
     */
    public function __construct($usuario, $asunto, $mensaje)
    {
        $this->usuario = $usuario;
        $this->asunto = $asunto;
        $this->mensaje = $mensaje;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject($this->asunto)
                    ->view('emails.aviso_admin')
                    ->with([
                        'usuario' => $this->usuario,
                        'mensaje' => $this->mensaje
                    ]);
    }
}