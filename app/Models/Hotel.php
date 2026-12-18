<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $table = 'hotels';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'rue1',
        'rue2',
        'cp',
        'ville',
        'telephone',
        'descourt',
        'deslong',
        'prix',
        'motpasse'
    ];

    /**
     * Un hôtel possède plusieurs chambres
     */
    public function chambres()
    {
        return $this->hasMany(Chambre::class, 'hotel_id');
    }

    /**
     * Un hôtel possède plusieurs photos
     */
    public function photos()
    {
        return $this->hasMany(Photo::class, 'hotel_id');
    }

    /**
     * Un hôtel possède plusieurs réservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'hotel_id');
    }

    /**
     * Un hôtel possède plusieurs équipements (table associative equipement_hotel)
     */
    public function equipements()
    {
        return $this->belongsToMany(Equipement::class, 'equipement_hotel', 'hotel_id', 'equipement_id');
    }
}
