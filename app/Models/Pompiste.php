<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Chargement;

class Pompiste extends Model
{
    use HasFactory;

    protected $primaryKey = 'cin';
    public $incrementing = false;

    protected $fillable = [
        'cin', 'nom', 'prenom', 'photo', 'email', 'tel', 'adresse', 'ville'
    ];

    public function chargements()
    {
        return $this->hasMany(Chargement::class, 'cin', 'cin');
    }
}
