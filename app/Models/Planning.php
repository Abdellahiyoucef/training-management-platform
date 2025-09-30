<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    use HasFactory;
    protected $table="Planning";
    protected $fillable = ['formations_id', 'date_début', 'date_fin', 'lieu_formation', 'nom_formateur'];


    
      // Relation n:1 avec Admin
      public function admin()
      {
          return $this->belongsTo(Admin::class);
      }
  
      // Relation n:1 avec Formation
      public function formation()
    {
        return $this->belongsTo(Formation::class, 'formations_id');
    }

      // Relation 1:n avec Formulaire
      public function formulaire()
      {
          return $this->hasMany(Formulaire::class);
      }
        protected static function boot()
{
    parent::boot();

    static::creating(function ($planning) {
        $year = now()->format('y'); // année 2025 => 25
        $number = str_pad(static::count() + 1, 2, '0', STR_PAD_LEFT);
        $planning->custom_id = 'PLAN-N' . $number . '-' . $year;
    });
}

}
