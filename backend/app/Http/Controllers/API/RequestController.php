<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequestStatusRequest;
use App\Http\Requests\ServiceRequestStoreRequest;
use App\Http\Resources\ServiceRequestResource;
use App\Models\ServiceRequest;
use App\Services\AuditLogger;
use App\Services\ServiceCatalog\RequestManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function __construct(
        private readonly RequestManager $manager,
        private readonly AuditLogger $auditLogger,
    ) {
    }

    public function index(Request $request)
    {
        $requests = $this->manager->paginate($request->all());

        return ServiceRequestResource::collection($requests);
    }

    public function store(ServiceRequestStoreRequest $request): JsonResponse
    {
        $serviceRequest = $this->manager->store($request->validated(), $request->user());

        $this->auditLogger->log('Solicitudes', 'Crear', $request->user(), $serviceRequest);

        return (new ServiceRequestResource($serviceRequest))->response()->setStatusCode(201);
    }

    public function show(ServiceRequest $serviceRequest): ServiceRequestResource
    {
        return new ServiceRequestResource($serviceRequest->load(['service', 'requester']));
    }

    public function updateStatus(ServiceRequestStatusRequest $request, ServiceRequest $serviceRequest): ServiceRequestResource
    {
        $serviceRequest = $this->manager->updateStatus($serviceRequest, $request->validated('status'));

        $this->auditLogger->log('Solicitudes', 'Actualizar Estado', $request->user(), $serviceRequest);

        return new ServiceRequestResource($serviceRequest);
    }

    public function destroy(Request $request, ServiceRequest $serviceRequest): JsonResponse
    {
        $serviceRequest->delete();

        $this->auditLogger->log('Solicitudes', 'Eliminar', $request->user(), $serviceRequest);

        return response()->json([], 204);
    }
}
