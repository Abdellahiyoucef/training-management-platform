<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class role_users extends Model
{
    use HasFactory;
    protected $table="role_users ";
    protected $fillable = ['id_user','id_role'];


    public function role()
    {
        return $this->belongsToMany(Role::class);
    }

    public function users()
    {
        return $this->belongsToMany(users::class);
    }



    
}
