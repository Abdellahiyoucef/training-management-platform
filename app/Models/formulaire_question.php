<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formulaire_question extends Model
{
    use HasFactory;
    protected $table=" formulaire_question";
    protected $fillable = ['id_formulaire','id_question'];


    public function formulaire()
    {
        return $this->belongsToMany(formulaire::class);
    }

    public function question()
    {
        return $this->belongsToMany(question::class);
    }

    
}
