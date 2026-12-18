<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chambre extends Model
{
    protected $table = 'chambres';
    public $timestamps = false;

    protected $fillable = [
        'numero',
        'hotel_id'
    ];

    /**
     * Une chambre appartient à un hôtel
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    /**
     * Une chambre peut appartenir à plusieurs réservations
     */
    public function reservations()
    {
        return $this->belongsToMany(Reservation::class, 'chambre_reservation', 'chambre_id', 'reservation_id');
    }
}
