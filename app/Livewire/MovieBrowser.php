<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\TmdbService;

class MovieBrowser extends Component
{
    public string $search = '';
    public int $selectedGenre = 0;
    public string $sortBy = 'popularity';
    public ?array $selectedMovie = null;
    public array $movies = [];
    public array $genres = [];
    public string $mediaType = 'movie';

    protected TmdbService $tmdb;

    public function boot(TmdbService $tmdb): void
    {
        $this->tmdb = $tmdb;
    }

    public function mount(): void
    {
        $this->genres = $this->tmdb->getGenres();
        $this->loadMovies();
    }

    public function loadMovies(): void
    {
        $results = [];

        foreach ([1, 2, 3, 4, 5] as $page) {
            if (!empty($this->search)) {
                $data = $this->mediaType === 'movie'
                    ? $this->tmdb->searchMovies($this->search, $page)
                    : $this->tmdb->searchTv($this->search, $page);
            } else {
                $data = $this->mediaType === 'movie'
                    ? $this->tmdb->getPopularMovies($page)
                    : $this->tmdb->getPopularTv($page);
            }
            $results = array_merge($results, $data['results'] ?? []);
        }

        if ($this->selectedGenre) {
            $results = array_filter($results, fn($m) =>
                in_array($this->selectedGenre, $m['genre_ids'] ?? [])
            );
        }

        usort($results, function ($a, $b) {
            return match ($this->sortBy) {
                'rating' => $b['vote_average'] <=> $a['vote_average'],
                'release_date' => strcmp(
                    $b[$this->mediaType === 'movie' ? 'release_date' : 'first_air_date'] ?? '',
                    $a[$this->mediaType === 'movie' ? 'release_date' : 'first_air_date'] ?? ''
                ),
                default => $b['popularity'] <=> $a['popularity'],
            };
        });

        $this->movies = array_slice(array_values($results), 0, 100);
    }

    public function updatedSearch(): void { $this->loadMovies(); }
    public function updatedSelectedGenre(): void { $this->loadMovies(); }
    public function updatedSortBy(): void { $this->loadMovies(); }

    public function updatedMediaType(): void
    {
        $this->selectedGenre = 0;
        $this->search = '';
        $this->genres = $this->mediaType === 'movie'
            ? $this->tmdb->getGenres()
            : $this->tmdb->getGenresTv();
        $this->loadMovies();
    }

    public function selectMovie(int $id): void
    {
        $this->selectedMovie = $this->mediaType === 'movie'
            ? $this->tmdb->getMovieDetails($id)
            : $this->tmdb->getTvDetails($id);
    }

    public function closeMovie(): void { $this->selectedMovie = null; }

    public function render()
    {
        return view('livewire.movie-browser');
    }
}