<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    public $timestamps = false;
    protected $table = 'Annonce';
    protected $primaryKey = 'idAnnonce';

    protected $fillable = [
    'datePublication', 'type', 'disponible',
    'id_admin', 'id_biens', 'statut'
];

    public function bien()
    {
        return $this->belongsTo(Bien::class, 'id_biens', 'idBiens');
    }
}