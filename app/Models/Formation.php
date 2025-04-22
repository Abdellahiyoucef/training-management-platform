<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;
    protected $table="Formation";
    protected $fillable = ['nom_formation','periode_formation'];




    // Relation 1:n avec Planning
    public function planning()
    {
        return $this->hasMany(Planning::class);
    }
    
    // Relation n:1 avec Catalogue
    public function catalogue()
    {
        return $this->belongsTo(Catalogue::class);
    }
    public function inscriptions()
{
    return $this->hasMany(Inscription::class);
}
}
