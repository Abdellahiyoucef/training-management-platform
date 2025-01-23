<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;
    protected $table="Permission";
    protected $fillable = ['nom-permission'];


    // Relation n:n avec Role
    public function role()
    {
           return $this->belongsToMany(Role::class, 'role_permission');
    }
}
