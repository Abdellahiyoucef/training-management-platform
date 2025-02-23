<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalogue extends Model
{
    use HasFactory;
    protected $table="Catalogue";
    protected $fillable = ['nom_modul','description'];

    

    
       // Relation n:1 avec Admin
       public function admin()
       {
           return $this->belongsTo(Admin::class);
       }
   
       // Relation 1:n avec Formation
       public function formation()
       {
           return $this->hasMany(Formation::class);
       }
}
