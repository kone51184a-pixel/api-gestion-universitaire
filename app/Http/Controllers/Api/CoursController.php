<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CoursRequest;
use App\Models\Cours;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/cours : liste + filtrage
     *   ?filiere_id=1      cours d'une filière
     *   ?enseignant_id=3   cours d'un enseignant
     *   ?q=algo            cherche dans le code et l'intitulé
     */
    public function index(Request $request): JsonResponse
    {
        $query = Cours::with(['filiere', 'enseignant']);

        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->integer('filiere_id'));
        }

        if ($request->filled('enseignant_id')) {
            $query->where('enseignant_id', $request->integer('enseignant_id'));
        }

        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(function ($w) use ($q) {
                $w->where('code', 'like', "%{$q}%")->orWhere('intitule', 'like', "%{$q}%");
            });
        }

        $cours = $query->orderBy('code')->get();

        return $this->success($cours, $cours->count().' cours trouvé(s)');
    }

    // POST /api/cours
    public function store(CoursRequest $request): JsonResponse
    {
        $cours = Cours::create($request->validated())->load(['filiere', 'enseignant']);

        return $this->success($cours, 'Cours créé avec succès', 201);
    }

    // GET /api/cours/{id}
    public function show(Cours $cours): JsonResponse
    {
        return $this->success($cours->load(['filiere', 'enseignant']), 'Détail du cours');
    }

    // PUT/PATCH /api/cours/{id}
    public function update(CoursRequest $request, Cours $cours): JsonResponse
    {
        $cours->update($request->validated());

        return $this->success($cours->load(['filiere', 'enseignant']), 'Cours modifié avec succès');
    }

    // DELETE /api/cours/{id}
    public function destroy(Cours $cours): JsonResponse
    {
        $cours->delete();

        return $this->success(null, 'Cours supprimé avec succès');
    }
}
