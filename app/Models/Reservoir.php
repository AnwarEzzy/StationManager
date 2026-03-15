<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Chargement;

class Reservoir extends Model
{
    use HasFactory;
    protected $fillable = [
        'typeProduit', 'qteStock'
    ];

    public function chargements()
    {
        return $this->hasMany(Chargement::class, 'idReservoir', 'id');
    }
}
