<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ArtworkSearchTest extends TestCase
{
    public function test_only_public_domain_artworks_with_images_are_returned(): void
    {
        config(['cache.default' => 'array']);
        Cache::flush();
        Http::preventStrayRequests();
        Http::fake(['api.artic.edu/*' => Http::response([
            'config' => ['iiif_url' => 'https://www.artic.edu/iiif/2'],
            'data' => [
                ['id'=>1,'title'=>'Example','artist_title'=>'Artist','image_id'=>'2d484387-2509-5e8e-2c43-22f9981972eb','is_public_domain'=>true],
                ['id'=>2,'title'=>'Restricted','image_id'=>'2d484387-2509-5e8e-2c43-22f9981972eb','is_public_domain'=>false],
            ],
        ])]);
        $this->getJson('/artworks/search?q=monet')->assertOk()->assertJsonCount(1,'data')->assertJsonPath('data.0.id',1);
        $this->getJson('/artworks/search?q=monet')->assertOk();
        Http::assertSentCount(1);
    }

    public function test_search_requires_at_least_two_characters(): void
    {
        $this->getJson('/artworks/search?q=x')->assertUnprocessable()->assertJsonValidationErrors('q');
    }
}
