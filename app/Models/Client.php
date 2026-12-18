<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Client extends Authenticatable
{
    use Notifiable;

    protected $table = 'clients';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'mail',
        'motpasse'
    ];

    protected $hidden = [
        'motpasse'
    ];

    /**
     * Surcharge pour le mot de passe de connexion
     */
    public function getAuthPassword()
    {
        return $this->motpasse;
    }

    /**
     * Un client possède plusieurs réservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'client_id');
    }
}
