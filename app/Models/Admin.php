<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admin';  // Assurez-vous que la table est correctement définie

    protected $fillable = ['nom_utilisateur', 'email', 'mot_de_passe'];

  
     // Relation 1:n avec Planning
     public function planning()
     {
         return $this->hasMany(Planning::class);
     }
 
     // Relation 1:n avec Catalogue
     public function catalogue()
     {
         return $this->hasMany(Catalogue::class);
     }
 
     // Relation n:n avec Role
     public function role()
     {
         return $this->belongsToMany(Role::class, 'admin_role');
     }
     public function users()
     {
         return $this->belongsTo(users::class, 'users_admin');
     }
 
}
