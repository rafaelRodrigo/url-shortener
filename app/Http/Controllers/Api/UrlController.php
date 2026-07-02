<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UrlResource;
use App\Models\Url;
use App\Services\UrlShortenerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function __construct(
        private readonly UrlShortenerService $urlShortenerService
    ) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $urls = $this->urlShortenerService->list($request->query('search'));
            return UrlResource::collection($urls)->response();
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao buscar as URLs cadastradas.',
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $url = $this->urlShortenerService->shorten($request->original_url,);
            return (new UrlResource($url))->response()->setStatusCode(201);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao criar a URL encurtada.',
            ], 500);
        }
    }

    public function show(Url $url): JsonResponse
    {
        try {
            return (new UrlResource($url))
                ->response()
                ->setStatusCode(200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao buscar a URL.',
            ], 500);
        }
    }

    public function update(Request $request, Url $url): JsonResponse
    {
        try {
            $url = $this->urlShortenerService->update($url, $request->original_url);
            return (new UrlResource($url))
                ->response()
                ->setStatusCode(200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao atualizar a URL.',
            ], 500);
        }
    }

    public function destroy(Url $url): JsonResponse
    {
        try {
            $this->urlShortenerService->delete($url);
            return response()->json([
                'message' => 'URL removida com sucesso.',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao excluir a URL.',
            ], 500);
        }
    }
}
