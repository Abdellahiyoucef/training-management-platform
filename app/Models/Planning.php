<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    use HasFactory;
    protected $table="Planning";
    protected $fillable = ['formation_id', 'date_début', 'date_fin', 'lieu_formation', 'nom_formateur'];


    
      // Relation n:1 avec Admin
      public function admin()
      {
          return $this->belongsTo(Admin::class);
      }
  
      // Relation n:1 avec Formation
      public function formation()
      {
          return $this->belongsTo(Formation::class);
      }
  
      // Relation 1:n avec Formulaire
      public function formulaire()
      {
          return $this->hasMany(Formulaire::class);
      }

}
