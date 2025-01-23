<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formulaire extends Model
{
    use HasFactory;
    use HasFactory;
    protected $table="Formulaire";
    protected $fillable = ['id_question', 'id_choix', 'id_planning', 'nom_participant', 'commentaire'];

    
    
     // Relation n:1 avec Planning
    public function planning() {
        return $this->belongsTo(Planning::class);
    }

     // Relation 1:n avec Question
    public function question() {
        return $this->hasMany(Question::class);
    }
}
