@extends('layouts.main')

@section('content')

<div class="container py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-3 bg-secondary text-white rounded-3
                p-4 mb-4 shadow-sm">

        <div>
            <h2 class="fw-bold mb-1">
                Movies Catalogue
            </h2>

            <p class="text-white-50 mb-0">
                Browse
            </p>
        </div>

        <a href={{route('Mcreate') }} class="btn btn-light fw-semibold">

            <i class="fas fa-plus me-1"></i>

            Add Movie

        </a>

    </div>


        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <!-- Search Bar -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="input-group">

                <span class="input-group-text bg-light">
                    <i class="fas fa-search"></i>
                </span>

                <input type="text"
                       class="form-control"
                       placeholder="Search movies...">

                <button type="button" class="btn btn-dark">
                    Search
                </button>

            </div>

        </div>

    </div>


    <!-- Movie Cards -->
    <div class="row g-4">

        @foreach ($movies as $movie)

            <div class="col-12 col-lg-6">

                <div class="card h-100 border-0 shadow-sm rounded-3">

                    <div class="card-body d-flex flex-column p-4">

                        <div class="row g-3 mb-4">

                            <!-- Movie Poster -->
                            <div class="col-4">

                                <img
                                    src="app\resources\assets\The_Matrix.png"
                                    class="img-fluid rounded-3 shadow-sm w-100"
                                    alt="{{ $movie->movie_name }}">

                            </div>


                            <!-- Movie Information -->
                            <div class="col-8">

                                <div class="mb-2">

                                    <span class="badge rounded-pill bg-primary">
                                        {{ $movie->genre }}
                                    </span>

                                </div>

                                <h5 class="fw-bold text-break mb-2">
                                    {{ $movie->movie_name }}
                                </h5>

                                <div class="text-muted small mb-3">
                                    Published By: {{ $movie->production_company->company_name }}
                                </div>

                                <div class="small mb-2">

                                    <strong>Length:</strong>

                                    {{ $movie->movie_length }} minutes

                                </div>

                                <div class="small mb-3">

                                    <strong>Producer:</strong>

                                    {{ $movie->producer->producer_first_name }} {{ $movie->producer->producer_last_name }}

                                </div>

                                <span class="badge bg-warning text-dark">

                                    <i class="fas fa-star me-1"></i>

                                    rating: to do

                                </span>

                            </div>

                        </div>


                        <!-- Actions -->
                        <div class="mt-auto pt-3 border-top d-flex gap-2">

                            <a href={{route('Mdetails', $movie->id) }}
                               class="btn btn-primary flex-fill">

                                Details

                            </a>

                            <a href="#"
                               class="btn btn-outline-secondary flex-fill">

                                Edit

                            </a>

                            <a href="#"
                               class="btn btn-outline-danger flex-fill">

                                Delete

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection