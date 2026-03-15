<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chargement extends Model
{
    use HasFactory;
    protected $fillable = [
        'cin', 'immatriculation', 'idReservoir', 'qteCharge', 'prix'
    ];

    public function pompiste()
    {
        return $this->belongsTo(Pompiste::class, 'cin', 'cin');
    }

    public function reservoir()
    {
        return $this->belongsTo(Reservoir::class, 'idReservoir', 'id');
    }

    public function voiture()
    {
        return $this->belongsTo(Voiture::class, 'immatriculation', 'immatriculation');
    }
}
