<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Player extends Authenticatable
{
    use HasFactory, Notifiable;


    protected $table = 'players';

    protected $fillable = [
        'name', 'surname', 'email', 'telephone', 'username', 'password', 'sex', 'profile_photo', 'chips',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function createdTables(){
        return $this->hasMany(PokerTable::class, 'creator_id');
    }

    public function seats(){
        return $this->hasMany(SeatsTable::class);
    }

    

}
