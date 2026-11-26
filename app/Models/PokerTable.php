<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PokerTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'creator_id',
        'max_players',
        'small_blind',
        'big_blind',
        'status',
        'current_round',
        'flop_1',
        'flop_2',
        'flop_3',
        'turn',
        'river',
        'turn_speaker',
        'pot'
    ];

    public function seats(){
        return $this->hasMany(Seat::class);
    }

    public function creator(){
        return $this->belongsTo(User::class,'creator_id');
    }
}
