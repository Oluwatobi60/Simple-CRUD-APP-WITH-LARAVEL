<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tobestic extends Model
{
    // Define fillable fields
    protected $fillable = ['name', 'position', 'bio', 'skill_level', 'dojo_id'];
    /** @use HasFactory<\Database\Factories\TobesticFactory> */
    use HasFactory;

    // Define relationship to Dojo
    public function dojo()
    {
        return $this->belongsTo(Dojo::class);
    }       
}


