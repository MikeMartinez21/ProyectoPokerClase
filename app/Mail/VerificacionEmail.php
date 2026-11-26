<?php

namespace App\Mail;

use App\Models\Player;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificacionEmail extends Mailable
{
    use Queueable, SerializesModels;

    public Player $player;

    public function __construct(Player $player)
    {
        $this->player = $player;
    }

    public function build()
    {
        return $this->subject('Verifica tu cuenta en StarPlatinumPoker')
                    ->markdown('emails.verificacion');
    }
}
