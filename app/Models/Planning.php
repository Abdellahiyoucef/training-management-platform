<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    use HasFactory;
    protected $table="Planning";
    protected $fillable = ['id_formation', 'date_debut', 'date_fin', 'lieu_formation', 'nom_formateur'];


    
    // public function formation()
    // {
    //     return $this->belongsTo(Formation::class, 'id_formation');
    // }

    // public function formulaire()
    // {
    //     return $this->hasMany(Formulaire::class);
    // }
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
