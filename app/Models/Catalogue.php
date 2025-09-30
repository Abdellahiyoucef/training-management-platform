<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalogue extends Model
{
    use HasFactory;

    protected $fillable = ['formations_id', 'description', 'module', 'duree', 'objectifs', 'custom_id'];

    public function formation()
    {
        return $this->belongsTo(Formation::class, 'formations_id');
    }

    // Relation n:1 avec Admin
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($catalogue) {
            $year = now()->format('y');
            $number = str_pad(static::count() + 1, 2, '0', STR_PAD_LEFT);
            $catalogue->custom_id = 'CAT-N' . $number . '-' . $year;
        });
    }
}
