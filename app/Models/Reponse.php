<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reponse extends Model
{
    use HasFactory;

    protected $table = 'reponses'; 

    protected $fillable = [
        'planning_id',
        'nom_participant',
        'logistique_1', 'logistique_2', 'logistique_3', 'logistique_commentaire',
        'contenu_1', 'contenu_2', 'contenu_3', 'contenu_4', 'contenu_5', 'contenu_6', 'contenu_commentaire',
        'animateur_1', 'animateur_2', 'animateur_3', 'animateur_4', 'animateur_commentaire',
    ];

   
    public function formulaire()
    {
        return $this->belongsTo(Formulaire::class, 'formulaire_id');
    }

}