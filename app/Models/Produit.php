<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nom', 'prix', 'description', 'quantité', 'image', 'categorie_id'
    ];
    public function categorie(){
        return $this->belongsTo(Categorie::class);
    }
}
