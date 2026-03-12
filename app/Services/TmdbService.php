<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TmdbService
{
    private string $apiKey;
    private string $baseUrl;
    private string $imageBaseUrl = 'https://image.tmdb.org/t/p/';

    public function __construct()
    {
        $this->apiKey = config('services.tmdb.key');
        $this->baseUrl = config('services.tmdb.url');
    }

    public function getPopularMovies(int $page = 1): array
    {
        return Cache::remember("popular_movies_page_{$page}", 3600, function () use ($page) {
            $response = Http::get("{$this->baseUrl}/movie/popular", [
                'api_key' => $this->apiKey,
                'page' => $page,
            ]);

            return $response->json();
        });
    }

    public function getMovieDetails(int $id): array
    {
        return Cache::remember("movie_{$id}", 3600, function () use ($id) {
            $response = Http::get("{$this->baseUrl}/movie/{$id}", [
                'api_key' => $this->apiKey,
                'append_to_response' => 'credits,videos',
            ]);

            return $response->json();
        });
    }

    public function getGenres(): array
    {
        return Cache::remember('movie_genres', 86400, function () {
            $response = Http::get("{$this->baseUrl}/genre/movie/list", [
                'api_key' => $this->apiKey,
            ]);

            return $response->json('genres', []);
        });
    }

    public function searchMovies(string $query, int $page = 1): array
    {
        $response = Http::get("{$this->baseUrl}/search/movie", [
            'api_key' => $this->apiKey,
            'query' => $query,
            'page' => $page,
        ]);

        return $response->json();
    }

    public function getPosterUrl(string $path, string $size = 'w500'): string
    {
        return $this->imageBaseUrl . $size . $path;
    }

    public function getBackdropUrl(string $path, string $size = 'w1280'): string
    {
        return $this->imageBaseUrl . $size . $path;
    }

    public function getPopularTv(int $page = 1): array
    {
        return Cache::remember("popular_tv_page_{$page}", 3600, function () use ($page) {
            $response = Http::get("{$this->baseUrl}/tv/popular", [
                'api_key' => $this->apiKey,
                'page' => $page,
            ]);
            return $response->json();
        });
    }

    public function getTvDetails(int $id): array
    {
        return Cache::remember("tv_{$id}", 3600, function () use ($id) {
            $response = Http::get("{$this->baseUrl}/tv/{$id}", [
                'api_key' => $this->apiKey,
                'append_to_response' => 'credits',
            ]);
            return $response->json();
        });
    }

    public function getGenresTv(): array
    {
        return Cache::remember('tv_genres', 86400, function () {
            $response = Http::get("{$this->baseUrl}/genre/tv/list", [
                'api_key' => $this->apiKey,
            ]);
            return $response->json('genres', []);
        });
    }

    public function searchTv(string $query, int $page = 1): array
    {
        $response = Http::get("{$this->baseUrl}/search/tv", [
            'api_key' => $this->apiKey,
            'query' => $query,
            'page' => $page,
        ]);
        return $response->json();
    }
}