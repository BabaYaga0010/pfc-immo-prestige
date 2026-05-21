<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    public $timestamps = false;
    protected $table = 'Image';
    protected $primaryKey = 'idImage';

    protected $fillable = [
        'nom_fichier', 'chemin', 'id_biens'
    ];

    public function bien()
    {
        return $this->belongsTo(Bien::class, 'id_biens', 'idBiens');
    }
}