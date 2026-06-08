<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'titre',
        'description',
        'image_couverture',
        'niveau',
        'prix',
        'est_publie',
        'statut',
        'commentaire_admin',
    ];

    protected $casts = [
        'est_publie' => 'boolean',
        'prix'       => 'decimal:2',
    ];

    /**
     * Le formateur propriétaire du cours.
     */
    public function formateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * La catégorie du cours.
     */
    public function categorie()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Les chapitres du cours.
     */
    public function chapitres()
    {
        return $this->hasMany(Chapter::class)->orderBy('ordre');
    }

    /**
     * Les inscriptions à ce cours.
     */
    public function inscriptions()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Les étudiants inscrits à ce cours.
     */
    public function etudiants()
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    /**
     * Le certificat de ce cours.
     */
    public function certificats()
    {
        return $this->hasMany(Certificate::class);
    }
}