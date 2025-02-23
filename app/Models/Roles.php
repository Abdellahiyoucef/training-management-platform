<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $table="Roles";
    protected $fillable = ['name'];

  // Relation n:n avec Admin
  public function admin()
    {
        return $this->belongsToMany(Admin::class, 'admin_role');
    }
      // Relation n:n avec Permission
      public function permissions()
      {
          return $this->belongsToMany(Permission::class, 'role_permission'); 
      }
      

}
