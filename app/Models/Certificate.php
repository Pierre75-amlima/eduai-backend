<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'uuid',
        'pdf_path',
        'emis_le',
    ];

    protected $casts = [
        'emis_le' => 'datetime',
    ];

    /**
     * Génère automatiquement un UUID à la création.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($certificat) {
            $certificat->uuid = Str::uuid();
        });
    }

    /**
     * L'étudiant titulaire du certificat.
     */
    public function etudiant()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Le cours complété.
     */
    public function cours()
    {
        return $this->belongsTo(Course::class);
    }
}