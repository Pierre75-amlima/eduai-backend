<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom_complet',
        'domaines_expertise',
        'experience',
        'cv_path',
        'lien_linkedin',
        'lien_portfolio',
        'statut',
        'motif_refus',
        'decide_le',
    ];

    protected $casts = [
        'decide_le' => 'datetime',
    ];

    /**
     * L'utilisateur qui a soumis la candidature.
     */
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Vérifie si la candidature est en attente.
     */
    public function estEnAttente(): bool
    {
        return $this->statut === 'en_attente';
    }

    /**
     * Vérifie si la candidature est approuvée.
     */
    public function estApprouvee(): bool
    {
        return $this->statut === 'approuvee';
    }

    /**
     * Vérifie si la candidature est refusée.
     */
    public function estRefusee(): bool
    {
        return $this->statut === 'refusee';
    }
}