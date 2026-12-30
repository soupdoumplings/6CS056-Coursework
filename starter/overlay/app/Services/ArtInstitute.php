<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ArtInstitute
{
    public function search(string $query): array
    {
        return Cache::remember('aurea:aic:'.hash('sha256', mb_strtolower($query)), 900, function () use ($query) {
            $response = Http::acceptJson()
                ->connectTimeout(4)
                ->timeout(8)
                ->get('https://api.artic.edu/api/v1/artworks/search', [
                    'q' => $query,
                    'limit' => 12,
                    'fields' => 'id,title,artist_title,date_display,image_id,is_public_domain,style_title,style_titles',
                    'query' => ['bool' => ['filter' => [
                        ['term' => ['is_public_domain' => true]],
                        ['exists' => ['field' => 'image_id']],
                    ]]],
                ])->throw()->json();

            $base = rtrim((string) data_get($response, 'config.iiif_url'), '/');
            // Our client accepts images only from this museum host.
            if ($base !== 'https://www.artic.edu/iiif/2') {
                throw new \RuntimeException('Museum image endpoint changed.');
            }

            return collect($response['data'] ?? [])
                ->filter(fn ($art) => ($art['is_public_domain'] ?? false) === true
                    && preg_match('/^[0-9a-f-]{36}$/i', $art['image_id'] ?? ''))
                ->map(fn ($art) => [
                    'id' => (int) $art['id'],
                    'title' => $art['title'] ?? 'Untitled',
                    'artist' => $art['artist_title'] ?? 'Unknown artist',
                    'date' => $art['date_display'] ?? '',
                    'style' => implode(', ', $art['style_titles'] ?? array_filter([$art['style_title'] ?? null])),
                    'image' => $base.'/'.$art['image_id'].'/full/843,/0/default.jpg',
                ])->values()->all();
        });
    }
}
