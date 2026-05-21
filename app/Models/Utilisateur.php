<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    public $timestamps = false;
    protected $table = 'Utilisateur';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nom', 'prenom', 'email',
        'telephone', 'mot_de_passe', 'role'
    ];

    protected $hidden = ['mot_de_passe'];

    public function biens()
    {
        return $this->hasMany(Bien::class, 'id_agent');
    }

    public function annonces()
    {
        return $this->hasMany(Annonce::class, 'id_admin');
    }

    public function rendezVousClient()
    {
        return $this->hasMany(RendezVous::class, 'id_client');
    }

    public function rendezVousAgent()
    {
        return $this->hasMany(RendezVous::class, 'id_agent');
    }
}