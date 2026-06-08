<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'icone',
    ];

    /**
     * Une catégorie peut avoir plusieurs cours.
     */
    public function cours()
    {
        return $this->hasMany(Course::class);
    }
}