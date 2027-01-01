@extends('layouts.main')

@section('content')

<div class="container py-4">

    <!-- Page Header -->

    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-3 bg-secondary text-white rounded-3
                p-4 mb-4 shadow-sm">

        <div>

            <h2 class="fw-bold mb-1">


                {{ $movie->movie_name }}

            </h2>

            <p class="text-white-50 mb-0">

                Movie information and production details.

            </p>

        </div>

        <a href="{{ route('Mindex') }}"
           class="btn btn-light fw-semibold">

            <i class="fas fa-arrow-left me-1"></i>

            Back to Movies

        </a>

    </div>


    <!-- Movie Details -->

    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-body p-4">

            <div class="row g-4">


                <!-- Poster -->

                <div class="col-md-4 col-lg-3 text-center">

                    <img
                        src="//thumb.wikimedia.org/wikipedia/en/thumb/d/db/The_Matrix.png/250px-The_Matrix.png"
                        alt="{{ $movie->movie_name }} Poster"
                        class="img-fluid rounded-3 shadow-sm w-100"
                    >

                </div>


                <!-- Movie Information -->

                <div class="col-md-8 col-lg-5">

                    <div class="bg-light border rounded-3 p-4 h-100">

                        <h4 class="fw-bold text-dark mb-4">

                            <i class="fas fa-circle-info text-primary me-2"></i>

                            Movie Information

                        </h4>


                        <div class="d-flex flex-wrap gap-2 mb-4">

                            <span class="badge rounded-pill bg-primary px-3 py-2">

                                {{ $movie->genre }}

                            </span>

                            <span class="badge rounded-pill bg-secondary px-3 py-2">

                                <i class="fas fa-clock me-1"></i>

                                {{ $movie->movie_length }} min

                            </span>

                        </div>


                        <div class="mb-4">

                            <strong class="d-block text-muted small text-uppercase mb-2">

                                Description

                            </strong>

                            <div class="text-dark lh-lg">

                                {{ $movie->movie_description }}

                            </div>

                        </div>


                        <div class="border-top pt-3 mb-3">

                            <strong class="d-block text-muted small text-uppercase mb-1">

                                Production Cost

                            </strong>

                            <span class="fs-5 fw-semibold text-dark">

                                €{{ number_format($movie->movie_cost, 2) }}

                            </span>

                        </div>


                        <div class="border-top pt-3">

                            <strong class="d-block text-muted small text-uppercase mb-1">

                                Box Office Earnings

                            </strong>

                            <span class="fs-5 fw-semibold text-success">

                                €{{ number_format($movie->earning, 2) }}

                            </span>

                        </div>

                    </div>

                </div>


                <!-- Production Details -->

                <div class="col-lg-4">

                    <div class="bg-light border rounded-3 p-4 h-100">

                        <h4 class="fw-bold text-dark mb-4">

                            <i class="fas fa-video text-primary me-2"></i>

                            Production Details

                        </h4>


                        <div class="bg-white border rounded-3 p-3 mb-3">

                            <strong class="d-block text-muted small text-uppercase mb-2">

                                <i class="fas fa-user-tie me-1"></i>

                                Producer

                            </strong>

                            <span class="fw-semibold">

                                {{ $movie->producer->producer_first_name }}
                                {{ $movie->producer->producer_last_name }}

                            </span>

                        </div>


                        <div class="bg-white border rounded-3 p-3 mb-3">

                            <strong class="d-block text-muted small text-uppercase mb-2">

                                <i class="fas fa-video me-1"></i>

                                Director

                            </strong>

                            <span class="fw-semibold">

                                {{ $movie->director->director_first_name }}
                                {{ $movie->director->director_last_name }}

                            </span>

                        </div>


                        <div class="bg-white border rounded-3 p-3">

                            <strong class="d-block text-muted small text-uppercase mb-2">

                                <i class="fas fa-building me-1"></i>

                                Production Company

                            </strong>

                            <span class="fw-semibold">

                                {{ $movie->production_company->company_name }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Actions -->

            <hr class="my-4">


            <div class="d-flex flex-wrap justify-content-end gap-2">

                <a href="#"
                   class="btn btn-outline-secondary px-4">

                    <i class="fas fa-edit me-1"></i>

                    Edit Movie

                </a>


                <a href="#"
                   class="btn btn-outline-danger px-4">

                    <i class="fas fa-trash me-1"></i>

                    Delete Movie

                </a>

            </div>

        </div>

    </div>

</div>

@endsection