<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FiliereRequest;
use App\Models\Filiere;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class FiliereController extends Controller
{
    use ApiResponse;

    // GET /api/filieres : liste des filières (avec le nombre d'étudiants et de cours)
    public function index(): JsonResponse
    {
        $filieres = Filiere::withCount(['etudiants', 'cours'])->orderBy('nom')->get();

        return $this->success($filieres, 'Liste des filières');
    }

    // POST /api/filieres : créer une filière
    public function store(FiliereRequest $request): JsonResponse
    {
        $filiere = Filiere::create($request->validated());

        return $this->success($filiere, 'Filière créée avec succès', 201);
    }

    // GET /api/filieres/{id} : une filière avec ses étudiants et ses cours
    public function show(Filiere $filiere): JsonResponse
    {
        $filiere->load(['etudiants', 'cours.enseignant']);

        return $this->success($filiere, 'Détail de la filière');
    }

    // PUT/PATCH /api/filieres/{id} : modifier une filière
    public function update(FiliereRequest $request, Filiere $filiere): JsonResponse
    {
        $filiere->update($request->validated());

        return $this->success($filiere, 'Filière modifiée avec succès');
    }

    // DELETE /api/filieres/{id} : supprimer une filière (refusé si elle est encore utilisée)
    public function destroy(Filiere $filiere): JsonResponse
    {
        if ($filiere->etudiants()->exists() || $filiere->cours()->exists()) {
            return $this->error('Impossible de supprimer : cette filière a encore des étudiants ou des cours.', 409);
        }

        $filiere->delete();

        return $this->success(null, 'Filière supprimée avec succès');
    }
}
