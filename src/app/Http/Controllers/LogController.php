<?php

namespace App\Http\Controllers;

use App\Http\Resources\LogResource;
use App\Models\Log;
use Inertia\Inertia;
use Inertia\Response;

class LogController extends Controller
{
    public function list(): Response
    {
        $query = Log::query()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Log/List', [
            'list' => LogResource::collection($query)->toResponse(request())->getData(true)['data'],
        ]);
    }
}
