<?php

namespace App\Services;

use App\Models\Url;

class UrlShortenerService
{
    public function list(?string $search = null, int $perPage = 15)
    {
        $query = Url::query();
        if ($search) {
            $query->where('original_url', 'like', "%{$search}%")
            ->orWhere('short_code', 'like', "%{$search}%");
        }
        return $query->latest()->paginate($perPage);
    }

    public function shorten(string $originalUrl): Url
    {
        return Url::create(['original_url' => $originalUrl]);
    }

    public function update(Url $url, string $originalUrl): Url
    {
        $url->update(['original_url' => $originalUrl]);
        return $url;
    }

    public function delete(Url $url): void
    {
        $url->delete();
    }
}
