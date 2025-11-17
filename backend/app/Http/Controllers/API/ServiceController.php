<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceStoreRequest;
use App\Http\Requests\ServiceUpdateRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Services\AuditLogger;
use App\Services\ServiceCatalog\ServiceManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ServiceManager $manager,
        private readonly AuditLogger $auditLogger,
    ) {
    }

    public function index(Request $request)
    {
        $services = $this->manager->paginate($request->all());

        return ServiceResource::collection($services);
    }

    public function publicCatalog(Request $request)
    {
        $services = $this->manager->listPublicCatalog($request->all());

        return ServiceResource::collection($services);
    }

    public function store(ServiceStoreRequest $request): JsonResponse
    {
        $service = $this->manager->store($request->validated(), $request->user());

        $this->auditLogger->log('Servicios', 'Crear', $request->user(), $service);

        return (new ServiceResource($service->load(['category', 'subcategory', 'sla'])))->response()->setStatusCode(201);
    }

    public function show(Service $service): ServiceResource
    {
        return new ServiceResource($service->load(['category', 'subcategory', 'sla', 'templates.fields']));
    }

    public function update(ServiceUpdateRequest $request, Service $service): ServiceResource
    {
        $service = $this->manager->update($service, $request->validated(), $request->user());

        $this->auditLogger->log('Servicios', 'Actualizar', $request->user(), $service);

        return new ServiceResource($service);
    }

    public function destroy(Request $request, Service $service): JsonResponse
    {
        $this->manager->delete($service);

        $this->auditLogger->log('Servicios', 'Eliminar', $request->user(), $service);

        return response()->json([], 204);
    }
}
