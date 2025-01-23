<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class role_admin extends Model
{
    use HasFactory;
    protected $table="role_admin ";
    protected $fillable = ['id_admin','id_role'];


    public function role()
    {
        return $this->belongsToMany(Role::class);
    }

    public function admin()
    {
        return $this->belongsToMany(admin::class);
    }



    
}
