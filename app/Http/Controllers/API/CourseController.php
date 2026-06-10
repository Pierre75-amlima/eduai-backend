<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Lister tous les cours publiés — Public.
     */
    public function index()
    {
        $cours = Course::with(['formateur:id,name,avatar', 'categorie'])
            ->where('est_publie', true)
            ->where('statut', 'publie')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'cours' => $cours
        ]);
    }

    /**
     * Voir le détail d'un cours — Public.
     */
    public function show($id)
    {
        $cours = Course::with([
            'formateur:id,name,avatar,bio',
            'categorie',
            'chapitres.lecons'
        ])->findOrFail($id);

        return response()->json([
            'cours' => $cours
        ]);
    }

    /**
     * Créer un cours — Formateur uniquement.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'niveau'      => 'required|in:debutant,intermediaire,avance',
            'category_id' => 'required|exists:categories,id',
            'prix'        => 'nullable|numeric|min:0',
        ], [
            'titre.required'       => 'Le titre est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'description.min'      => 'La description doit contenir au moins 20 caractères.',
            'niveau.required'      => 'Le niveau est obligatoire.',
            'niveau.in'            => 'Le niveau doit être : debutant, intermediaire ou avance.',
            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists'   => 'La catégorie sélectionnée n\'existe pas.',
            'prix.numeric'         => 'Le prix doit être un nombre.',
            'prix.min'             => 'Le prix ne peut pas être négatif.',
        ]);

        $cours = Course::create([
            'user_id'     => $request->user()->id,
            'category_id' => $request->category_id,
            'titre'       => $request->titre,
            'description' => $request->description,
            'niveau'      => $request->niveau,
            'prix'        => $request->prix ?? 0,
            'statut'      => 'brouillon',
            'est_publie'  => false,
        ]);

        return response()->json([
            'message' => 'Cours créé avec succès.',
            'cours'   => $cours->load('categorie'),
        ], 201);
    }

    /**
     * Modifier un cours — Formateur propriétaire uniquement.
     */
    public function update(Request $request, $id)
    {
        $cours = Course::findOrFail($id);

        // Vérifier que le formateur est bien le propriétaire
        if ($cours->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Vous n\'êtes pas autorisé à modifier ce cours.'
            ], 403);
        }

        $request->validate([
            'titre'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string|min:20',
            'niveau'      => 'sometimes|in:debutant,intermediaire,avance',
            'category_id' => 'sometimes|exists:categories,id',
            'prix'        => 'sometimes|numeric|min:0',
        ]);

        $cours->update($request->only([
            'titre', 'description', 'niveau', 'category_id', 'prix'
        ]));

        return response()->json([
            'message' => 'Cours mis à jour avec succès.',
            'cours'   => $cours->fresh()->load('categorie'),
        ]);
    }

    /**
     * Soumettre un cours pour révision admin — Formateur propriétaire.
     */
    public function soumettre(Request $request, $id)
    {
        $cours = Course::findOrFail($id);

        if ($cours->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Vous n\'êtes pas autorisé à soumettre ce cours.'
            ], 403);
        }

        if ($cours->statut !== 'brouillon') {
            return response()->json([
                'message' => 'Ce cours a déjà été soumis.'
            ], 409);
        }

        $cours->update(['statut' => 'soumis']);

        return response()->json([
            'message' => 'Cours soumis pour révision. L\'admin va l\'examiner.',
            'cours'   => $cours->fresh(),
        ]);
    }

    /**
     * Publier un cours — Admin uniquement.
     */
    public function publier(Request $request, $id)
    {
        $cours = Course::findOrFail($id);

        $cours->update([
            'statut'     => 'publie',
            'est_publie' => true,
        ]);

        return response()->json([
            'message' => 'Cours publié avec succès.',
            'cours'   => $cours->fresh(),
        ]);
    }

    /**
     * Rejeter un cours — Admin uniquement.
     */
    public function rejeter(Request $request, $id)
    {
        $request->validate([
            'commentaire_admin' => 'required|string|min:20',
        ], [
            'commentaire_admin.required' => 'Le commentaire de rejet est obligatoire.',
            'commentaire_admin.min'      => 'Le commentaire doit contenir au moins 20 caractères.',
        ]);

        $cours = Course::findOrFail($id);

        $cours->update([
            'statut'             => 'rejete',
            'commentaire_admin'  => $request->commentaire_admin,
        ]);

        return response()->json([
            'message' => 'Cours rejeté.',
            'cours'   => $cours->fresh(),
        ]);
    }

    /**
     * Supprimer un cours — Formateur propriétaire uniquement.
     */
    public function destroy(Request $request, $id)
    {
        $cours = Course::findOrFail($id);

        if ($cours->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Vous n\'êtes pas autorisé à supprimer ce cours.'
            ], 403);
        }

        $cours->delete();

        return response()->json([
            'message' => 'Cours supprimé avec succès.'
        ]);
    }

    /**
     * Mes cours — Formateur connecté.
     */
    public function mesCours(Request $request)
    {
        $cours = Course::with('categorie')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'cours' => $cours
        ]);
    }
}