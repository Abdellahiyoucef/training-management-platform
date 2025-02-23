<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    protected $table="Question";
    protected $fillable = ['question','section'];



    // Relation n:1 avec Formulaire
    public function formulaire()
    {
        return $this->belongsTo(Formulaire::class);
    }

    // Relation 1:n avec Choix
    public function choix()
    {
        return $this->hasMany(Choix::class);
    }
}