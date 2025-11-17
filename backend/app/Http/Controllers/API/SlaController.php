<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\SlaLevelRequest;
use App\Http\Resources\SlaResource;
use App\Models\SlaLevel;
use App\Services\AuditLogger;
use App\Services\ServiceCatalog\SlaManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SlaController extends Controller
{
    public function __construct(
        private readonly SlaManager $manager,
        private readonly AuditLogger $auditLogger,
    ) {
    }

    public function index(Request $request)
    {
        $slas = $this->manager->paginate($request->all());
        return SlaResource::collection($slas);
    }

    public function store(SlaLevelRequest $request): SlaResource
    {
        $sla = $this->manager->store($request->validated());

        $this->auditLogger->log('SLA', 'Crear', $request->user(), $sla);

        return new SlaResource($sla);
    }

    public function show(SlaLevel $sla): SlaResource
    {
        return new SlaResource($sla);
    }

    public function update(SlaLevelRequest $request, SlaLevel $sla): SlaResource
    {
        $sla = $this->manager->update($sla, $request->validated());

        $this->auditLogger->log('SLA', 'Actualizar', $request->user(), $sla);

        return new SlaResource($sla);
    }

    public function destroy(Request $request, SlaLevel $sla): JsonResponse
    {
        $this->manager->delete($sla);

        $this->auditLogger->log('SLA', 'Eliminar', $request->user(), $sla);

        return response()->json([], 204);
    }
}
