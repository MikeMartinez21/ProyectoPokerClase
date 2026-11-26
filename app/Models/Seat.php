<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'poker_table_id',
        'player_id',
        'position',
        'session_stack',
        'card_1',
        'card_2',
        'buy_in'
    ];

    public function table(){
        return $this->belongsTo(PokerTable::class, 'poker_tabla_id');
    }
    
    public function user(){
        return $this->belongsTo(Player::class);
    }

    public function player()
{
    // Un asiento pertenece a un jugador
    return $this->belongsTo(Player::class, 'player_id'); 
}
}
