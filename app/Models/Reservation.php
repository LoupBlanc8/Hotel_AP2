<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    public $timestamps = false;

    protected $fillable = [
        'datedebut',
        'datefin',
        'hotel_id',
        'client_id'
    ];

    /**
     * Une réservation concerne un hôtel
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    /**
     * Une réservation appartient à un client
     */
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    /**
     * Une réservation concerne une ou plusieurs chambres
     */
    public function chambres()
    {
        return $this->belongsToMany(Chambre::class, 'chambre_reservation', 'reservation_id', 'chambre_id');
    }
}
