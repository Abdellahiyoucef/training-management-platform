<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;
    protected $table="Formations";
    protected $fillable = ['nom_formation','periode_formation'];



    public function catalogues()
    {
        return $this->hasMany(Catalogue::class, 'formations_id');
    }
    
    public function plannings()
    {
        return $this->hasMany(Planning::class, 'formation_id');
    }
    public function inscriptions()
{
    return $this->hasMany(Inscription::class);
}
protected static function boot()
{
    parent::boot();

    static::creating(function ($formation) {
        $year = now()->format('y'); // année 2025 => 25
        $number = str_pad(static::count() + 1, 2, '0', STR_PAD_LEFT);
        $formation->custom_id = 'FORM-N' . $number . '-' . $year;
    });
}
}
