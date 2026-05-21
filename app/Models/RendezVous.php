<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    public $timestamps = false;
    protected $table = 'RendezVous';
    protected $primaryKey = 'idRdv';

    protected $fillable = [
        'dateRdv', 'heur', 'statut',
        'id_client', 'id_agent', 'id_reception', 'id_biens'
    ];

    public function bien()
    {
        return $this->belongsTo(Bien::class, 'id_biens', 'idBiens');
    }

    public function client()
    {
        return $this->belongsTo(Utilisateur::class, 'id_client');
    }

    public function agent()
    {
        return $this->belongsTo(Utilisateur::class, 'id_agent');
    }

    public function reception()
    {
        return $this->belongsTo(Utilisateur::class, 'id_reception');
    }
}