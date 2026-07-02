<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UrlResource;
use App\Models\Url;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Url::query();

        if ($search = $request->query('search')) {
            $query->where('original_url', 'like', "%{$search}%")
                ->orWhere('short_code', 'like', "%{$search}%");
        }

        $urls = $query->latest()->paginate(15);

        return UrlResource::collection($urls)
            ->response()
            ->setStatusCode(200);
    }

    public function store(Request $request): JsonResponse
    {
        $url = Url::create([
            'original_url' => $request->original_url,
        ]);

        return (new UrlResource($url))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Url $url): JsonResponse
    {
        return (new UrlResource($url))
            ->response()
            ->setStatusCode(200);
    }

    public function update(Request $request, Url $url): JsonResponse
    {
        $url->update([
            'original_url' => $request->original_url,
        ]);

        return (new UrlResource($url))
            ->response()
            ->setStatusCode(200);
    }

    public function destroy(Url $url): JsonResponse
    {
        $url->delete();

        return response()->json([
            'message' => 'URL removida com sucesso.',
        ], 200);
    }
}
