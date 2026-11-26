<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sala Buia</title>

    {{-- css bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    {{-- css mio --}}
    <link rel="stylesheet" href="/style.css">
</head>
<body>

    {{-- navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark p-0 fixed-top">
    <div class="container-fluid bg-homepage py-3">
      <button class="navbar-toggler border-0 ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Apri il menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a class="nav-link text-white fw-bold" aria-current="page" href="/">Home</a>
          <a class="nav-link text-white fw-bold" href="{{ route('films') }}">I miei film preferiti</a>
          <a class="nav-link text-white fw-bold" href="{{ route('about_me') }}">Chi sono</a>
        </div>
      </div>
    </div>
  </nav>

    {{-- header --}}
    <header class="container-fluid">
        <div class="vh-100 row align-items-center header-2">
            <div class="col-12 text-center text-white">
                <h1 class="display-1 fw-bold">Sala Buia</h1>
            </div>
        </div>
    </header>

    {{-- film --}}
    <main class="container my-5">
        <section class="row">
            <h2 class="fs-3">I miei film preferiti</h2>

            @foreach ($movies as $movie)
            <article class="col-12 col-md-4">
                <div class="card">
                    <img src="/Media/poster.svg" class="card-img-top" alt="{{ $movie['title'] }}">
                    <div class="card-body">
                        <h5 class="card-title">Film: {{ $movie['title'] }}</h5>
                        <p class="card-text"><span class="fw-bold">Genere: </span> {{ $movie['category'] }}</p>
                        <a href="{{ route('film_show', ['id' => $movie['id']]) }}" class="btn btn-primary">Dettagli</a>
                    </div>
                </div>
            </article>
            @endforeach
        </section>
    </main>

    {{-- footer --}}
  <footer class="container-fluid bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container text-center text-md-start">
      <div class="row text-center text-md-start">

        <!-- colonna 1 per brand e descrizione -->
        <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 fw-bold text-warning">Sala Buia</h5>
          <p>
            Un piccolo diario di cinema: titoli in sala, recensioni sincere e i film che non smetterei mai di rivedere.
          </p>
        </div>

        <!-- Colonna 2 link -->
        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 fw-bold text-warning">Navigazione</h5>
          <p class="mb-2">
            <a href="/" class="text-white text-decoration-none">Home</a>
          </p>
          <p class="mb-2">
            <a href="{{ route('films') }}" class="text-white text-decoration-none">I miei film preferiti</a>
          </p>
          <p class="mb-2">
            <a class="nav-link text-white" href="{{ route('about_me') }}">Chi sono</a>
          </p>
        </div>

        <!-- Colonna 3 contatti -->
        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 fw-bold text-warning">Contatti</h5>
          <p class="mb-2">
            <i class="bi bi-envelope-fill me-2"></i> redazione@salabuia.it
          </p>
          <p class="mb-2">
            <i class="bi bi-geo-alt-fill me-2"></i> Torino, Italia
          </p>
        </div>

      </div>

      <hr class="mb-4 mt-4">

      <!-- Bottom Footer: Copyright -->
      <div class="row align-items-center">
        <div class="col-md-12 text-center">
          <p class="mb-0 text-secondary">
            © 2026 <strong class="text-white">Sala Buia</strong>. Tutti i diritti riservati.
          </p>
        </div>
      </div>
    </div>
  </footer>

    {{-- java bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    {{-- mio javascript --}}
    <script src="/script.js"></script>
</body>
</html>