<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipement extends Model
{
    protected $table = 'equipements';
    public $timestamps = false;

    protected $fillable = [
        'libelle',
        'logo'
    ];

    /**
     * Un équipement peut être présent dans plusieurs hôtels
     */
    public function hotels()
    {
        return $this->belongsToMany(Hotel::class, 'equipement_hotel', 'equipement_id', 'hotel_id');
    }
}
