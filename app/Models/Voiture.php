<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Voiture;

class Voiture extends Model
{
    use HasFactory;
    protected $primaryKey = 'immatriculation';
    public $incrementing = false;

    protected $fillable = [
        'immatriculation', 'modele', 'couleur', 'marque'
    ];

    public function chargements()
    {
        return $this->hasMany(Chargement::class, 'immatriculation', 'immatriculation');
    }
}
