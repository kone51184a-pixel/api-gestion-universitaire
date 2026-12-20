<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EtudiantRequest;
use App\Models\Etudiant;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/etudiants : liste + recherche
     *   ?q=diarra       cherche dans matricule, nom, prénom et email
     *   ?filiere_id=2   seulement les étudiants de cette filière
     */
    public function index(Request $request): JsonResponse
    {
        $query = Etudiant::with('filiere');

        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(function ($w) use ($q) {
                $w->where('matricule', 'like', "%{$q}%")
                  ->orWhere('nom', 'like', "%{$q}%")
                  ->orWhere('prenom', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }

        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->integer('filiere_id'));
        }

        $etudiants = $query->orderBy('nom')->orderBy('prenom')->get();

        return $this->success($etudiants, $etudiants->count().' étudiant(s) trouvé(s)');
    }

    // POST /api/etudiants
    public function store(EtudiantRequest $request): JsonResponse
    {
        $etudiant = Etudiant::create($request->validated())->load('filiere');

        return $this->success($etudiant, 'Étudiant créé avec succès', 201);
    }

    // GET /api/etudiants/{id}
    public function show(Etudiant $etudiant): JsonResponse
    {
        return $this->success($etudiant->load('filiere'), 'Détail de l\'étudiant');
    }

    // PUT/PATCH /api/etudiants/{id}
    public function update(EtudiantRequest $request, Etudiant $etudiant): JsonResponse
    {
        $etudiant->update($request->validated());

        return $this->success($etudiant->load('filiere'), 'Étudiant modifié avec succès');
    }

    // DELETE /api/etudiants/{id}
    public function destroy(Etudiant $etudiant): JsonResponse
    {
        $etudiant->delete();

        return $this->success(null, 'Étudiant supprimé avec succès');
    }
}
