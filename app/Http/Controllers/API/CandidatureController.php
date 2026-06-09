<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Http\Request;

class CandidatureController extends Controller
{
    /**
     * Soumettre une candidature formateur.
     * Accessible uniquement par les étudiants.
     */
    public function soumettre(Request $request)
    {
        // Vérifier que l'utilisateur est bien un étudiant
        if (!$request->user()->estEtudiant()) {
            return response()->json([
                'message' => 'Seuls les étudiants peuvent soumettre une candidature.'
            ], 403);
        }

        // Vérifier qu'il n'a pas déjà une candidature
        if ($request->user()->candidature) {
            return response()->json([
                'message' => 'Vous avez déjà soumis une candidature.',
                'statut'  => $request->user()->candidature->statut,
            ], 409);
        }

        // Validation des données
        $request->validate([
            'nom_complet'        => 'required|string|max:100',
            'domaines_expertise' => 'required|string|max:255',
            'experience'         => 'required|string|min:50',
            'lien_linkedin'      => 'nullable|url',
            'lien_portfolio'     => 'nullable|url',
        ], [
            'nom_complet.required'        => 'Le nom complet est obligatoire.',
            'domaines_expertise.required' => 'Les domaines d\'expertise sont obligatoires.',
            'experience.required'         => 'L\'expérience est obligatoire.',
            'experience.min'              => 'L\'expérience doit contenir au moins 50 caractères.',
            'lien_linkedin.url'           => 'Le lien LinkedIn doit être une URL valide.',
            'lien_portfolio.url'          => 'Le lien portfolio doit être une URL valide.',
        ]);

        // Création de la candidature
        $candidature = Candidature::create([
            'user_id'            => $request->user()->id,
            'nom_complet'        => $request->nom_complet,
            'domaines_expertise' => $request->domaines_expertise,
            'experience'         => $request->experience,
            'lien_linkedin'      => $request->lien_linkedin,
            'lien_portfolio'     => $request->lien_portfolio,
            'statut'             => 'en_attente',
        ]);

        return response()->json([
            'message'      => 'Candidature soumise avec succès. Elle sera examinée par notre équipe.',
            'candidature'  => $candidature,
        ], 201);
    }

    /**
     * Voir le statut de sa propre candidature.
     */
    public function monStatut(Request $request)
    {
        $candidature = $request->user()->candidature;

        if (!$candidature) {
            return response()->json([
                'message' => 'Vous n\'avez pas encore soumis de candidature.'
            ], 404);
        }

        return response()->json([
            'candidature' => $candidature
        ]);
    }

    /**
     * Lister toutes les candidatures — Admin uniquement.
     */
    public function listerTout(Request $request)
    {
        $candidatures = Candidature::with('utilisateur')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'candidatures' => $candidatures
        ]);
    }

    /**
     * Approuver une candidature — Admin uniquement.
     */
    public function approuver(Request $request, $id)
    {
        $candidature = Candidature::findOrFail($id);

        // Vérifier que la candidature est bien en attente
        if (!$candidature->estEnAttente()) {
            return response()->json([
                'message' => 'Cette candidature a déjà été traitée.'
            ], 409);
        }

        // Mettre à jour la candidature
        $candidature->update([
            'statut'     => 'approuvee',
            'decide_le'  => now(),
        ]);

        // Changer le rôle de l'utilisateur en formateur
        $candidature->utilisateur->update([
            'role' => 'formateur'
        ]);

        return response()->json([
            'message'      => 'Candidature approuvée. L\'utilisateur est maintenant formateur.',
            'candidature'  => $candidature->fresh(),
        ]);
    }

    /**
     * Refuser une candidature — Admin uniquement.
     */
    public function refuser(Request $request, $id)
    {
        $candidature = Candidature::findOrFail($id);

        // Vérifier que la candidature est bien en attente
        if (!$candidature->estEnAttente()) {
            return response()->json([
                'message' => 'Cette candidature a déjà été traitée.'
            ], 409);
        }

        // Validation du motif de refus
        $request->validate([
            'motif_refus' => 'required|string|min:20',
        ], [
            'motif_refus.required' => 'Le motif de refus est obligatoire.',
            'motif_refus.min'      => 'Le motif doit contenir au moins 20 caractères.',
        ]);

        // Mettre à jour la candidature
        $candidature->update([
            'statut'      => 'refusee',
            'motif_refus' => $request->motif_refus,
            'decide_le'   => now(),
        ]);

        return response()->json([
            'message'     => 'Candidature refusée.',
            'candidature' => $candidature->fresh(),
        ]);
    }
}