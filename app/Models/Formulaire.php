<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formulaire extends Model
{
    use HasFactory;
    use HasFactory;
    protected $table="Formulaire";
    protected $fillable = [
        'planning_id',
        'nom_participant',
        'logistique_1', 'logistique_2', 'logistique_3', 'logistique_commentaire',
        'contenu_1', 'contenu_2', 'contenu_3', 'contenu_4', 'contenu_5', 'contenu_6', 'contenu_commentaire',
        'animateur_1', 'animateur_2', 'animateur_3', 'animateur_4', 'animateur_commentaire',
    ];



    public function planning()
    {
        return $this->belongsTo(Planning::class);
    }
}
