<div class="min-h-screen bg-gray-950 text-white">
    <!-- Header -->
    <div class="bg-gray-900 border-b border-gray-800 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="flex items-center gap-2 bg-gray-800 rounded-lg p-1">
                    <button
                        wire:click="$set('mediaType', 'movie')"
                        class="{{ $mediaType === 'movie' ? 'bg-blue-600 text-white' : 'text-gray-400 hover:text-white' }} px-4 py-1.5 rounded-md text-sm font-medium transition"
                    >
                        Movies
                    </button>
                    <button
                        wire:click="$set('mediaType', 'tv')"
                        class="{{ $mediaType === 'tv' ? 'bg-blue-600 text-white' : 'text-gray-400 hover:text-white' }} px-4 py-1.5 rounded-md text-sm font-medium transition"
                    >
                        TV Shows
                    </button>
                </div>
                <div class="flex flex-wrap gap-3 items-center">
                    <!-- Search -->
                    <input
                        wire:model.live.debounce.400ms="search"
                        type="text"
                        placeholder="Search {{ $mediaType === 'movie' ? 'movies' : 'TV shows' }}..."
                        class="bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-sm text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 w-56"
                    />
                    <!-- Genre Filter -->
                    <select
                        wire:model.live="selectedGenre"
                        class="bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-blue-500"
                    >
                        <option value="0">All Genres</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre['id'] }}">{{ $genre['name'] }}</option>
                        @endforeach
                    </select>
                    <!-- Sort -->
                    <select
                        wire:model.live="sortBy"
                        class="bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-blue-500"
                    >
                        <option value="popularity">Most Popular</option>
                        <option value="rating">Top Rated</option>
                        <option value="release_date">Latest</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Movie Grid -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <p class="text-gray-400 text-sm mb-6">Showing {{ count($movies) }} {{ $mediaType === 'movie' ? 'movies' : 'TV shows' }}</p>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach($movies as $movie)
                <div
                    wire:click="selectMovie({{ $movie['id'] }})"
                    class="cursor-pointer group relative rounded-xl overflow-hidden bg-gray-900 hover:ring-2 hover:ring-blue-500 transition-all duration-200 hover:scale-105"
                >
                    @if($movie['poster_path'])
                        <img
                            src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}"
                            alt="{{ $movie['title'] ?? $movie['name'] ?? '' }}"
                            class="w-full aspect-[2/3] object-cover"
                            loading="lazy"
                        />
                    @else
                        <div class="w-full aspect-[2/3] bg-gray-800 flex items-center justify-center">
                            <span class="text-4xl">{{ $mediaType === 'movie' ? '🎬' : '📺' }}</span>
                        </div>
                    @endif
                    <div class="p-3">
                        <h3 class="text-sm font-semibold text-white truncate">
                            {{ $movie['title'] ?? $movie['name'] ?? 'Unknown' }}
                        </h3>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-yellow-400 text-xs font-medium">⭐ {{ number_format($movie['vote_average'], 1) }}</span>
                            <span class="text-gray-400 text-xs">
                                {{ substr($movie['release_date'] ?? $movie['first_air_date'] ?? '', 0, 4) }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Detail Modal -->
    @if($selectedMovie)
        <div
            class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4"
            wire:click.self="closeMovie"
        >
            <div class="bg-gray-900 rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
                <!-- Backdrop -->
                @if(!empty($selectedMovie['backdrop_path']))
                    <div class="relative h-64 overflow-hidden rounded-t-2xl">
                        <img
                            src="https://image.tmdb.org/t/p/w1280{{ $selectedMovie['backdrop_path'] }}"
                            class="w-full h-full object-cover"
                            alt=""
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent"></div>
                        <button wire:click="closeMovie" class="absolute top-4 right-4 bg-black/50 hover:bg-black/80 rounded-full w-9 h-9 flex items-center justify-center text-white transition">✕</button>
                    </div>
                @else
                    <div class="flex justify-end p-4">
                        <button wire:click="closeMovie" class="bg-gray-800 hover:bg-gray-700 rounded-full w-9 h-9 flex items-center justify-center text-white transition">✕</button>
                    </div>
                @endif

                <div class="p-6 flex gap-6">
                    <!-- Poster -->
                    @if(!empty($selectedMovie['poster_path']))
                        <img
                            src="https://image.tmdb.org/t/p/w300{{ $selectedMovie['poster_path'] }}"
                            class="w-32 h-48 object-cover rounded-lg flex-shrink-0 -mt-16 relative z-10 ring-4 ring-gray-900"
                            alt="{{ $selectedMovie['title'] ?? $selectedMovie['name'] ?? '' }}"
                        />
                    @endif

                    <div class="flex-1 min-w-0">
                        <h2 class="text-2xl font-bold text-white">
                            {{ $selectedMovie['title'] ?? $selectedMovie['name'] ?? 'Unknown' }}
                        </h2>
                        @if(!empty($selectedMovie['tagline']))
                            <p class="text-gray-400 italic text-sm mt-1">{{ $selectedMovie['tagline'] }}</p>
                        @endif

                        <div class="flex flex-wrap gap-3 mt-3 text-sm">
                            <span class="text-yellow-400 font-semibold">⭐ {{ number_format($selectedMovie['vote_average'], 1) }}/10</span>
                            <span class="text-gray-400">{{ $selectedMovie['vote_count'] }} votes</span>
                            <span class="text-gray-400">
                                {{ substr($selectedMovie['release_date'] ?? $selectedMovie['first_air_date'] ?? '', 0, 4) }}
                            </span>
                            @if(!empty($selectedMovie['runtime']))
                                <span class="text-gray-400">{{ $selectedMovie['runtime'] }}min</span>
                            @endif
                            @if(!empty($selectedMovie['number_of_seasons']))
                                <span class="text-gray-400">{{ $selectedMovie['number_of_seasons'] }} season{{ $selectedMovie['number_of_seasons'] > 1 ? 's' : '' }}</span>
                            @endif
                        </div>

                        <!-- Genres -->
                        @if(!empty($selectedMovie['genres']))
                            <div class="flex flex-wrap gap-2 mt-3">
                                @foreach($selectedMovie['genres'] as $genre)
                                    <span class="bg-blue-600/30 text-blue-300 text-xs px-3 py-1 rounded-full">{{ $genre['name'] }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Overview -->
                @if(!empty($selectedMovie['overview']))
                    <div class="px-6 pb-4">
                        <h3 class="text-gray-300 font-semibold mb-2">Overview</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">{{ $selectedMovie['overview'] }}</p>
                    </div>
                @endif

                <!-- Cast -->
                @if(!empty($selectedMovie['credits']['cast']))
                    <div class="px-6 pb-6">
                        <h3 class="text-gray-300 font-semibold mb-3">Cast</h3>
                        <div class="flex gap-3 overflow-x-auto pb-2">
                            @foreach(array_slice($selectedMovie['credits']['cast'], 0, 10) as $actor)
                                <div class="flex-shrink-0 text-center w-16">
                                    @if($actor['profile_path'])
                                        <img
                                            src="https://image.tmdb.org/t/p/w185{{ $actor['profile_path'] }}"
                                            class="w-16 h-16 rounded-full object-cover mx-auto"
                                            alt="{{ $actor['name'] }}"
                                        />
                                    @else
                                        <div class="w-16 h-16 rounded-full bg-gray-700 flex items-center justify-center mx-auto text-xl">👤</div>
                                    @endif
                                    <p class="text-xs text-gray-300 mt-1 truncate">{{ $actor['name'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>