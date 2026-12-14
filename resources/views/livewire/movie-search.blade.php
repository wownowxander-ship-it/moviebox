<div class="movie-search">
    <form wire:submit="$refresh" class="search-form">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search movies...">
        <button type="submit">Search</button>
    </form>

    <div class="search-results">
        @forelse ($posts as $post)
            <div class="movie-card" wire:key="{{ $post['id'] }}">
                @if (!empty($post['poster_path']))
                    <img src="https://image.tmdb.org/t/p/w342{{ $post['poster_path'] }}" alt="{{ $post['title'] }}">
                @endif
                <p>{{ $post['title'] }} ({{ substr($post['release_date'] ?? '', 0, 4) }})</p>
            </div>
        @empty
            @if (strlen($search) >= 2)
                <p>No results for "{{ $search }}"</p>
            @endif
        @endforelse
    </div>
</div>
            