<?php

namespace App\Http\Controllers;

use App\Http\Requests\DomainCheckRequest;
use App\Http\Resources\DomainCheckResource;
use App\Models\DomainCheck;
use Exception;
use Inertia\Inertia;
use Inertia\Response;

class DomainCheckController extends Controller
{
    public function list(): Response
    {
        $query = DomainCheck::query()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('DomainCheck/List', [
            'list' => DomainCheckResource::collection($query)->toResponse(request())->getData(true)['data'],
        ]);
    }

    public function store(DomainCheckRequest $request)
    {
        try {
            DomainCheck::create($request->all());
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->redirectTo('/domain-check');
    }

    public function update(DomainCheck $domain, DomainCheckRequest $request)
    {
        try {
            $domain->update($request->except(['id']));
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->redirectTo('/domain-check');
    }

    public function destroy($id)
    {
        $domain = DomainCheck::query()->findOrFail($id);
        $domain->delete();

        return response()->redirectTo('/domain-check');
    }
}
