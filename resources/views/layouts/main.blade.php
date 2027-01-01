<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MovieBase</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">


      <link rel="stylesheet"
      href="https://www.w3schools.com/lib/w3-theme-blue.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>


<body class="bg-primary bg-opacity-10 d-flex flex-column min-vh-100">


    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark w3-theme-d5
            shadow-lg p-3 mb-5">
    <div class="container">

        <!-- Logo -->

        <a class="navbar-brand d-flex align-items-center fw-bold fs-4"
           href="{{ route('Mindex') }}">

            <span class="p-2">  

                <i class="fas fa-film"></i>

            </span>

            MovieBase

        </a>


        <!-- Mobile Navbar Button -->

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- Navbar Links -->

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav me-auto gap-lg-3 ms-lg-4">

                <li class="nav-item">

                    <a class="nav-link fw-semibold"
                       href="{{ route('Mindex') }}">

                        <i class="fas fa-film me-1"></i>

                        Movies

                    </a>

                </li>


                <li class="nav-item">

                    <a class="nav-link fw-semibold" 
                       href="{{ route('Pindex') }}">

                        <i class="fas fa-user-tie me-1"></i>

                        Producer

                    </a>

                </li>


                <li class="nav-item">

                    <a class="nav-link fw-semibold" href="#">

                        <i class="fas fa-video me-1"></i>

                        Director

                    </a>

                </li>


                <li class="nav-item">

                    <a class="nav-link fw-semibold" href="#">

                        <i class="fas fa-building me-1"></i>

                        Company

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>


    <!-- Page Content -->

    <main class="flex-grow-1 py-3">

        @yield('content')

    </main>


    <!-- Footer -->

<footer class="bg-black text-white py-4 mt-auto">

    <div class="container">

        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3">

            <div>

                <span class="fw-bold fs-5">

                    <i class="fas fa-film me-2"></i>

                    MovieBase

                </span>

                <p class="text-white small mb-0 mt-1">

                    Movie Database Application

                </p>

            </div>

            <span class="text-white small">

                <i class="fas fa-video me-1"></i>

                Movies Catalogue

            </span>

        </div>

    </div>

</footer>


    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>