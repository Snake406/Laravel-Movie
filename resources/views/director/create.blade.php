@extends('layouts.main')

@section('content')

<div class="container py-4">

    <!-- Page Header -->

    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-3 bg-secondary text-white rounded-3
                p-4 mb-4 shadow-sm">

        <div>

            <h2 class="fw-bold mb-1">

                <i class="fas fa-video me-2"></i>

                Add New Director

            </h2>

            <p class="text-white-50 mb-0">

                Add a new director to the database.

            </p>

        </div>

        <a href="#" class="btn btn-light fw-semibold">

            <i class="fas fa-arrow-left me-1"></i>

            Back to Directors

        </a>

    </div>


    <!-- Director Form -->

    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-bottom p-4">

            <h5 class="fw-bold mb-0">

                <i class="fas fa-video text-primary me-2"></i>

                Director Information

            </h5>

        </div>


        <div class="card-body p-4">

            <form action="#" method="post">
                @csrf

                <div class="row g-4">


                    <!-- First Name -->

                    <div class="col-md-6">

                        <label for="director_first_name"
                               class="form-label fw-semibold">

                            First Name

                        </label>

                        <input type="text"
                               id="director_first_name"
                               name="director_first_name"
                               class="form-control"
                               placeholder="Enter first name"
                               required>

                    </div>


                    <!-- Last Name -->

                    <div class="col-md-6">

                        <label for="director_last_name"
                               class="form-label fw-semibold">

                            Last Name

                        </label>

                        <input type="text"
                               id="director_last_name"
                               name="director_last_name"
                               class="form-control"
                               placeholder="Enter last name"
                               required>

                    </div>


                    <!-- Date of Birth -->

                    <div class="col-md-6">

                        <label for="director_date_at_birth"
                               class="form-label fw-semibold">

                            Date of Birth

                        </label>

                        <input type="date"
                               id="director_date_at_birth"
                               name="director_date_at_birth"
                               class="form-control"
                               required>

                    </div>


                    <!-- Salary -->

                    <div class="col-md-6">

                        <label for="director_salary"
                               class="form-label fw-semibold">

                            Salary

                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-light">

                                €

                            </span>

                            <input type="number"
                                   id="director_salary"
                                   name="director_salary"
                                   class="form-control"
                                   placeholder="Enter salary"
                                   min="0"
                                   step="0.01"
                                   required>

                        </div>

                    </div>


                    <!-- Email -->

                    <div class="col-12">

                        <label for="director_email"
                               class="form-label fw-semibold">

                            Email Address

                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-light">

                                <i class="fas fa-envelope"></i>

                            </span>

                            <input type="email"
                                   id="director_email"
                                   name="director_email"
                                   class="form-control"
                                   placeholder="Enter email address"
                                   required>

                        </div>

                    </div>

                </div>


                <!-- Form Buttons -->

                <hr class="my-4">

                <div class="d-flex flex-wrap justify-content-end gap-2">

                    <a href="#"
                       class="btn btn-outline-secondary px-4">

                        Cancel

                    </a>

                    <button type="submit"
                            class="btn btn-primary px-4">

                        <i class="fas fa-save me-1"></i>

                        Add Director

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection