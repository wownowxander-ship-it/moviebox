@extends("layout")

@section("head")
<header class="site-header d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
    <livewire:movie-search />
</header>
@endsection

@section("content")

<link rel="stylesheet" href="{{ asset('assets/css/movies.css') }}">

<div class="mb-page">
    <h1 class="movies-title">Now <span>Showing</span></h1>

    @if ($movies->isEmpty())
        <p class="movies-empty">No movies yet. Check back soon.</p>
    @else
        <div class="mb-grid">
            @foreach ($movies as $movie)
                <article class="mb-card">
                    <div class="mb-poster">
                        @if ($movie->poster_path)
                            <img src="https://image.tmdb.org/t/p/w500{{ $movie->poster_path }}"
                                 alt="{{ $movie->title }}"
                                 loading="lazy">
                        @else
                            <div class="poster-placeholder">{{ $movie->title }}</div>
                        @endif
                    </div>

                    <div class="mb-body">
                        <h2 class="movie-title">{{ $movie->title }}</h2>

                        @if ($movie->trailer_key)
                            <p class="trailer-label">Trailer</p>
                            <div class="trailer-wrap">
                                <iframe
                                    src="https://www.youtube.com/embed/{{ $movie->trailer_key }}"
                                    title="{{ $movie->title }} trailer"
                                    loading="lazy"
                                    allowfullscreen></iframe>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>

@endsection