<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ==========================================
    // Helpers de rôle
    // ==========================================

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function estFormateur(): bool
    {
        return $this->role === 'formateur';
    }

    public function estCandidat(): bool
    {
        return $this->role === 'candidat';
    }

    public function estEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    // ==========================================
    // Relations
    // ==========================================

    /**
     * Les cours créés par ce formateur.
     */
    public function cours()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Les inscriptions de cet étudiant.
     */
    public function inscriptions()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Les cours auxquels cet étudiant est inscrit.
     */
    public function coursInscrits()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }

    /**
     * Les leçons complétées par cet étudiant.
     */
    public function leconsCompletees()
    {
        return $this->hasMany(LessonCompletion::class);
    }

    /**
     * Les messages du chat IA de cet utilisateur.
     */
    public function messagesChat()
    {
        return $this->hasMany(ChatMessage::class);
    }

    /**
     * Les certificats obtenus par cet étudiant.
     */
    public function certificats()
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * La candidature formateur de cet utilisateur.
     */
    public function candidature()
    {
        return $this->hasOne(Candidature::class);
    }
}