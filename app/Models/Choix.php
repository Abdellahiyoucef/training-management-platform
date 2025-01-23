<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Choix extends Model
{
    use HasFactory;
    protected $table="Choix";
    protected $fillable = ['text_choix','question_id'];

        
   // Relation n:1 avec Question
 public function question()
  {
    return $this->belongsTo(Question::class);
  }
}
