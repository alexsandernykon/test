<?php

namespace App\Http\Controllers;

use App\Enums\StatusEnum;
use App\Http\Requests\StoreDomainRequest;
use App\Http\Requests\UpdateDomainRequest;
use App\Http\Resources\DomainResource;
use App\Http\Resources\UsersResource;
use App\Models\User;
use App\Models\Domain;
use Exception;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class DomainController extends Controller
{
    public function list(): Response
    {
        $query = Domain::query()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Domain/List', [
            'domains' => DomainResource::collection($query)->toResponse(request())->getData(true)['data'],
        ]);
    }

    public function users(): JsonResponse
    {
        $query = User::query()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json(UsersResource::collection($query));
    }

    public function store(StoreDomainRequest $request)
    {
        try {
            Domain::create([
                'user_id' => $request->userId,
                'domain' => $request->domain,
                'status' => $request->status ?? StatusEnum::INACTIVE,
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->redirectTo('/domains');
    }

    public function update(Domain $domain, UpdateDomainRequest $request)
    {
        try {
            $domain->update([
                'domain' => $request->domain,
                'status' => $request->status ?? StatusEnum::INACTIVE,
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->redirectTo('/domains');
    }

    public function destroy($id)
    {
        $domain = Domain::query()->findOrFail($id);
        $domain->delete();

        return response()->redirectTo('/domains');
    }
}
