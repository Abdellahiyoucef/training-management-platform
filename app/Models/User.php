<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{

    use HasApiTokens, HasFactory, Notifiable,HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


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
//       public function inscriptions()
// {
//     return $this->hasMany(Inscription::class);
// }

      // Relation n:n avec Role
    //   public function role()
    //   {
    //       return $this->belongsToMany(Role::class, 'user_role');
    //   }
             protected static function boot()
{
    parent::boot();

    static::creating(function ($user) {
        $year = now()->format('y'); // année 2025 => 25
        $number = str_pad(static::count() + 1, 2, '0', STR_PAD_LEFT);
        $user->custom_id = 'UTIL-N' . $number . '-' . $year;
    });
}


}
