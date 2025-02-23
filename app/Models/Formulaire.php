<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formulaire extends Model
{
    use HasFactory;
    use HasFactory;
    protected $table="Formulaire";
    protected $fillable = ['question_id', 'choix_id', 'planning_id', 'nom_participant', 'commentaire'];

    
    public function reponses() {
        return $this->hasMany(Reponse::class, 'id_formulaire');
    }
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function choix()
    {
        return $this->belongsTo(Choix::class);
    }

    public function planning()
    {
        return $this->belongsTo(Planning::class);
    }
}
