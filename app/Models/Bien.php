<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bien extends Model
{
    public $timestamps = false;

    protected $table = 'Biens';

    protected $primaryKey = 'idBiens';

    protected $fillable = [
        'titre', 'description', 'prix',
        'adresse', 'categorie', 'id_agent'
    ];

    public function agent()
    {
        return $this->belongsTo(Utilisateur::class, 'id_agent');
    }

    public function images()
    {
        return $this->hasMany(Image::class, 'id_biens', 'idBiens');
    }

    public function annonce()
    {
        return $this->hasOne(Annonce::class, 'id_biens', 'idBiens');
    }
}