<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnseignantRequest;
use App\Models\Enseignant;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class EnseignantController extends Controller
{
    use ApiResponse;

    // GET /api/enseignants
    public function index(): JsonResponse
    {
        $enseignants = Enseignant::withCount('cours')->orderBy('nom')->get();

        return $this->success($enseignants, 'Liste des enseignants');
    }

    // POST /api/enseignants
    public function store(EnseignantRequest $request): JsonResponse
    {
        $enseignant = Enseignant::create($request->validated());

        return $this->success($enseignant, 'Enseignant créé avec succès', 201);
    }

    // GET /api/enseignants/{id} : un enseignant avec ses cours
    public function show(Enseignant $enseignant): JsonResponse
    {
        $enseignant->load('cours.filiere');

        return $this->success($enseignant, 'Détail de l\'enseignant');
    }

    // PUT/PATCH /api/enseignants/{id}
    public function update(EnseignantRequest $request, Enseignant $enseignant): JsonResponse
    {
        $enseignant->update($request->validated());

        return $this->success($enseignant, 'Enseignant modifié avec succès');
    }

    // DELETE /api/enseignants/{id} : refusé s'il donne encore des cours
    public function destroy(Enseignant $enseignant): JsonResponse
    {
        if ($enseignant->cours()->exists()) {
            return $this->error('Impossible de supprimer : cet enseignant donne encore des cours.', 409);
        }

        $enseignant->delete();

        return $this->success(null, 'Enseignant supprimé avec succès');
    }
}
