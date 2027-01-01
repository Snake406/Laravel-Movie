@extends('layouts.main')

@section('content')

<div class="container py-4">

    <!-- Page Header -->

    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-3 bg-secondary text-white rounded-3
                p-4 mb-4 shadow-sm">

        <div>

            <h2 class="fw-bold mb-1">


                Add New Movie

            </h2>

            <p class="text-white-50 mb-0">

                Add a new movie to the database.

            </p>

        </div>

        <a href="{{ route('Mindex') }}"
           class="btn btn-light fw-semibold">

            <i class="fas fa-arrow-left me-1"></i>

            Back to Movies

        </a>

    </div>


    <!-- Add Movie Form -->

    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-bottom p-4">

            <h5 class="fw-bold mb-0">

                <i class="fas fa-plus-circle text-primary me-2"></i>

                Add Movie

            </h5>

        </div>


        <div class="card-body p-4">

            <form action="{{  route('movie.store')}}" method="post">
                @csrf

                <div class="row g-4">


                    <!-- Left Side -->

                    <div class="col-lg-8">


                        <!-- Movie Name -->

                        <div class="mb-4">

                            <label for="movie_name"
                                   class="form-label fw-semibold">

                                Movie Name

                            </label>

                            <input type="text"
                                   id="movie_name"
                                   name="movie_name"
                                   class="form-control"
                                   placeholder="Enter movie name"
                                   value="{{ old('movie_name') }}"
                                   required>

                        </div>


                        <!-- Description -->

                        <div class="mb-4">

                            <label for="description"
                                   class="form-label fw-semibold">

                                Description

                            </label>

                            <textarea id="description"
                                      name="description"
                                      class="form-control"
                                      rows="5"
                                      placeholder="Enter a short description of the movie..."
                                      required>{{ old('description') }}</textarea>

                        </div>


                        <div class="row g-3 mb-4">


                            <!-- Movie Cost -->

                            <div class="col-md-6">

                                <label for="movie_cost"
                                       class="form-label fw-semibold">

                                    Movie Cost

                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light">

                                        €

                                    </span>

                                    <input type="number"
                                           id="movie_cost"
                                           name="movie_cost"
                                           class="form-control"
                                           min="0"
                                           step="1.00">

                                </div>

                            </div>


                            <!-- Movie Earnings -->

                            <div class="col-md-6">

                                <label for="earning"
                                       class="form-label fw-semibold">

                                    Movie Earnings

                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light">

                                        €

                                    </span>

                                    <input type="number"
                                           id="earning"
                                           name="earning"
                                           class="form-control"
                                           min="0"
                                           step="100.00">

                                </div>

                            </div>


                            <!-- Movie Length -->

                            <div class="col-md-6">

                                <label for="movie_length"
                                       class="form-label fw-semibold">

                                    Movie Length (In Minutes)

                                </label>

                                <div class="input-group">

                                    <input type="number"
                                           id="movie_length"
                                           name="movie_length"
                                           class="form-control"
                                           placeholder="120"
                                           min="1"
                                           value="{{ old('movie_length') }}"
                                           required>

                                    <span class="input-group-text bg-light">

                                        Minutes

                                    </span>

                                </div>

                            </div>


                            <!-- Genre -->

                            <div class="col-md-6">

                                <label for="genre"
                                       class="form-label fw-semibold">

                                    Enter a genre

                                </label>

                                <input type="text"
                                       id="genre"
                                       name="genre"
                                       class="form-control"
                                       placeholder="Enter Genre"
                                       value="{{ old('movie_name') }}"
                                       required>

                            </div>

                        </div>


                        <!-- Production Information -->

                        <div class="bg-light border rounded-3 p-4">

                            <h5 class="fw-bold mb-4">

                                <i class="fas fa-video text-primary me-2"></i>

                                Production Details

                            </h5>


                            <!-- Producer -->

                            <div class="mb-3">

                                <label for="producer_id"
                                       class="form-label fw-semibold">

                                    <i class="fas fa-user-tie text-secondary me-1"></i>

                                    Producer

                                </label>

                                <select id="producer_id"
                                        name="producer_id"
                                        class="form-select"
                                        required>

                                    <option value="" selected disabled>

                                        Select a producer

                                    </option>

                                    @foreach($movies->unique('producer_id') as $movproducer)

                                        <option value="{{ $movproducer->producer->id }}">

                                            {{ $movproducer->producer->producer_first_name }}
                                            {{ $movproducer->producer->producer_last_name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <!-- Director -->

                            <div class="mb-3">

                                <label for="director_id"
                                       class="form-label fw-semibold">

                                    <i class="fas fa-video text-secondary me-1"></i>

                                    Director

                                </label>

                                <select id="director_id"
                                        name="director_id"
                                        class="form-select"
                                        required>

                                    <option value="" selected disabled>

                                        Select a director

                                    </option>

                                    @foreach($movies->unique('director_id') as $movdirector)

                                        <option value="{{$movdirector->director_id}}">

                                            {{ $movdirector->director->director_first_name }}
                                            {{ $movdirector->director->director_last_name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <!-- Production Company -->

                            <div>

                                <label for="production_company_id"
                                       class="form-label fw-semibold">

                                    <i class="fas fa-building text-secondary me-1"></i>

                                    Production Company

                                </label>

                                <select id="production_company_id"
                                        name="production_company_id"
                                        class="form-select"
                                        required>

                                    <option value="" selected disabled>

                                        Select a production company

                                    </option>

                                    @foreach($movies->unique('production_company_id') as $prdcom)

                                        <option value="{{$prdcom->director_id}}">

                                            {{ $prdcom->production_company->company_name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                    </div>


                    <!-- Right Side - Poster -->

                    <div class="col-lg-4">

                        <div class="card bg-light border rounded-3 h-100">

                            <div class="card-body p-4">

                                <h5 class="fw-bold mb-4">

                                    <i class="fas fa-image text-primary me-2"></i>

                                    Movie Poster

                                </h5>


                                <!-- Poster Preview -->

                                <div class="text-center mb-4">

                                    <div id="posterPlaceholder"
                                         class="ratio ratio-1x1 bg-secondary-subtle
                                                border rounded-3 overflow-hidden">

                                        <div class="d-flex flex-column
                                                    align-items-center
                                                    justify-content-center
                                                    text-secondary">

                                            <i class="fas fa-film fa-3x"></i>

                                            <span class="mt-3 fw-semibold">

                                                Poster Preview

                                            </span>

                                        </div>

                                    </div>


                                    <img id="posterPreview"
                                         src=""
                                         alt="Poster Preview"
                                         class="d-none img-fluid rounded-3
                                                shadow-sm w-100 object-fit-cover">

                                </div>


                                <!-- Poster Upload -->

                                <div class="mb-3">

                                    <label for="poster"
                                           class="form-label fw-semibold">

                                        Upload Poster

                                    </label>

                                    <input type="file"
                                           class="form-control"
                                           id="poster"
                                           name="poster"
                                           accept="image/png,image/jpeg,image/jpg,image/webp">

                                    <small class="form-text text-muted">

                                        Supported:
                                        JPG, JPEG, PNG or WEBP.

                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Form Buttons -->

                <hr class="my-4">


                <div class="d-flex flex-wrap justify-content-end gap-2">

                    <a href="{{ route('Mindex') }}"
                       class="btn btn-outline-secondary px-4">

                        Cancel

                    </a>

                    <button type="submit"
                            class="btn btn-primary px-4">

                        <i class="fas fa-save me-1"></i>

                        Add Movie

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection