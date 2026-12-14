@extends("layout")
@section("head")
<header class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
    <style>
        /* ---------- Hero banner ---------- */
.hero {
    position: relative;
    display: flex;
    align-items: flex-end;           /* pushes text to the bottom */
    min-height: 80vh;
    background-size: cover;
    background-position: center top;
    background-repeat: no-repeat;
    color: #fff;
}

/* dark fade at the bottom so the text is readable */
.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(0, 0, 0, 0.95) 0%,
        rgba(0, 0, 0, 0.55) 30%,
        rgba(0, 0, 0, 0) 65%
    );
}

.hero-content {
    position: relative;              /* sits above the fade */
    z-index: 1;
    max-width: 800px;
    padding: 0 5% 60px;
}

.hero-tag {
    margin-bottom: 8px;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

.hero-title {
    margin-bottom: 12px;
    font-size: clamp(2.5rem, 6vw, 4rem);
    font-weight: 700;
}

.hero-desc {
    margin-bottom: 24px;
    font-size: 1.05rem;
    line-height: 1.5;
}

.hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.btn-hero {
    padding: 12px 20px;
    background: #29abe2;
    color: #fff;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 2px;
    transition: background 0.2s;
}

.btn-hero:hover {
    background: #1d8fbd;
    color: #fff;
}

/* ---------- Optional: HBO-style header ---------- */
header .nav-link {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

/* ---------- Mobile ---------- */
@media (max-width: 576px) {
    .hero { min-height: 70vh; }
    .hero-content { padding-bottom: 40px; }
}

.middle_deg
{
    margin:auto;
    text-align:center;
    color:grey;
    padding-top:20px;
}


.section-title {
    text-align: center;
    font-size: 2rem;
    margin: 40px 0 30px;
}

.card-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 28px;
    max-width: 1100px;
    margin:  auto;
    padding: 0 20px;
    padding-bottom: 50px;
}

.card {
    text-align: left;
    border: none;              /* removes the grey outline from before */
    background: none;
}


.poster {
    position: relative;
    overflow: hidden;
    border-radius: 6px;
    aspect-ratio: 16 / 9;
}


.poster img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}

.overlay {
    position: absolute;
    inset: 0;
    padding: 14px;
    display: flex;
    align-items: flex-end;
    background: linear-gradient(to top, rgba(0,0,0,0.92), rgba(0,0,0,0.55));
    opacity: 0;
    transform: translateY(12px);
    transition: opacity 0.3s ease, transform 0.3s ease;
    overflow: hidden;
}

.overlay p {
    margin: 0;
    color: #fff;
    font-size: 0.8rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 6;     /* cuts long text with "..." */
    -webkit-box-orient: vertical;
    overflow: hidden;
}




.card:hover .overlay {
    opacity: 1;
    transform: translateY(0);
}

.card:hover .poster img {
    transform: scale(1.05);    /* slight zoom on hover */
}

.card .label {
    display: block;
    margin-top: 10px;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #777;
}

.card h3 {
    margin: 4px 0 0;
    font-size: 1rem;
    font-weight: 700;
    text-transform: capitalize;   /* "fight club" becomes "Fight Club" */
}

/*this is the css for the middle black section on the body*/

.promo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 60px;
    padding: 50px 80px;
    color: #fff;
    background: linear-gradient(90deg, #000 0%, #3a3f4b 45%, #000 100%);
}

.promo-posters {
    display: flex;
    gap: 25px;
}

.promo-posters img {
    width: 230px;
    aspect-ratio: 2 / 3;        /* portrait shape */
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}

.promo-text {
    text-align: center;
    max-width: 320px;
}

.promo-text h2 {
    font-weight: 300;           /* thin text like HBO's */
    font-size: 2rem;
    line-height: 1.3;
}

.promo-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 14px 32px;
    background: #f8f9fa;
    color: #000;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.85rem;
    text-decoration: none;
}


.footer-poster {
    margin-top: 70px ;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 60px;
    padding: 50px 80px;
    color: #fff;
   background-image:
        linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
        url('/img/poster-wall-rotated.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.footer-tag
{
    text-align: center;
    font-size:20px ;
    font-weight:700 ;
}

.hero-slider { position: relative; height: 80vh; background: #000; }

.hero-slider .slide {
    position: absolute;
    inset: 0;
    background-position: center 25%;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.8s, visibility 0.8s;
}

.hero-slider .slide.active { opacity: 1; visibility: visible; }

@media (max-width: 576px) {
    .hero-slider { height: 70vh; }
}


    </style>

    <div class="col-md-3 mb-2 mb-md-0">
        <a href="/" class="d-inline-flex link-body-emphasis text-decoration-none">
            <svg class="bi" width="40" height="32" role="img" aria-label="Bootstrap">
                <use xlink:href="#bootstrap"></use>
            </svg>
        </a>
    </div>

    <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
        <li><a href="#" class="nav-link px-2 link-secondary">Home</a></li>
        <li><a href="#" class="nav-link px-2">Series</a></li>

        <li><a href="{{route('pages.movies')}}" class="nav-link px-2">movies</a></li>

        <li><a href="{{route('pages.newsandblogs')}}" class="nav-link px-2">New and Blogs</a></li>


        <li><a href="#" class="nav-link px-2">Contact Us</a></li>
    </ul>

    <div class="col-md-3 text-end">
        @guest
            <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
        @endguest

        @auth
            <a href="{{ route('home') }}" class="btn btn-outline-primary me-2">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary">Logout</button>
            </form>
        @endauth
    </div>

</header>
@endsection

@section('content')
    <div class="hero-slider">
        <p style="color:#fff; padding:20px;">Posts: {{ $posts->count() }}</p>
    @foreach ($posts->take(8) as $post)
       <section class="hero slide {{ $loop->first ? 'active' : '' }}"
         style="background-image: url('https://image.tmdb.org/t/p/w1280{{ $post->backdrop_path ?? $post->poster_path }}');">
            <div class="hero-content">
                <p class="hero-tag">New movies</p>
                <h1 class="hero-title">{{ $post->title }}</h1>
                <p class="hero-desc">{{ Str::limit($post->description, 150) }}</p>
               <div class="hero-buttons">
    @if (!empty($post->trailer_key))
        <a href="https://www.youtube.com/watch?v={{ $post->trailer_key }}"
           class="btn-hero" target="_blank" rel="noopener">&#9654; Watch the trailer</a>
    @endif
    <a href="{{ route('pages.movies') }}" class="btn-hero">Find out more</a>
</div>
            </div>
        </section>
    @endforeach
</div>

<script>
    const slides = document.querySelectorAll('.hero-slider .slide');
    let current = 0;

    if (slides.length > 1) {
        setInterval(() => {
            slides[current].classList.remove('active');
            current = (current + 1) % slides.length;
            slides[current].classList.add('active');
        }, 5000);
    }
</script>


     <div class="middle_deg">
      <h2 class="section-title">Stream and Download Latest</h2>

<div class="card-row">
    @foreach($posts->take(4) as $post)
        <div class="card">
            <div class="poster">
<img src="https://image.tmdb.org/t/p/w780{{ $post->backdrop_path ?? $post->poster_path }}" alt="{{ $post->title }}">
                <div class="overlay">
                    <p>{{ $post->description }}</p>
                </div>
            </div>
            <span class="label">{{ $post->rating }}</span>
            <h3>{{ $post->title }}</h3>
        </div>
    @endforeach
</div>




<div>
    <section class="promo">
    <div class="promo-posters">
        @foreach($posts->take(3) as $post)
             <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
        @endforeach
    </div>

    <div class="promo-text">
        <h1>Moviebox</h1>
        <h2>Must-See Series, Movies &amp; More</h2>
        <a href="" class="promo-btn">Stream Now</a>
    </div>
</section>
</div>




     </div>
@endsection


@section('footer')
  <section class="footer-poster" style="background-image: url('{{ asset('img/poster-wall.jpg') }}');">
        <div class="footer-content">
            <p class="footer-tag">Movie-box</p>
            <h1 class="footer-text">All the movies you ever want in one place</h1>

            <div class="footer-buttons">
            <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
                <li><a href="" class="nav-link px-2" style="color: antiquewhite">About</a></li>
                <li><a href="" class="nav-link px-2" style="color: antiquewhite">Contact Us</a></li>
                <li><a href="" class="nav-link px-2" style="color: antiquewhite">Moviebox</a></li>


            </ul>


            <ul  class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
                <li><a href="" class="small btn-legal d-inline-block  nav-link px-2" style="color: antiquewhite" >Private Policy</a></li>
                <li><a href="" class="small btn-legal d-inline-block nav-link px-2" style="color: antiquewhite">Terms of use</a></li>
                <li><a href="" class="small btn-legal d-inline-block nav-link px-2" style="color: antiquewhite">Cookie Setttings</a></li>
            </ul>

            


            </div>
        </div>
    </section>

@endsection

