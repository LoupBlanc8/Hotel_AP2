<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $table = 'photos';
    public $timestamps = false;

    protected $fillable = [
        'nomfichier',
        'hotel_id'
    ];

    /**
     * Une photo appartient à un hôtel
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }
}
