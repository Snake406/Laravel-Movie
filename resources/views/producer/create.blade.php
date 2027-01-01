@extends('layouts.main')

@section('content')

<div class="container py-4">

    <!-- Page Header -->

    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-3 bg-secondary text-white rounded-3
                p-4 mb-4 shadow-sm">

        <div>

            <h2 class="fw-bold mb-1">

                <i class="fas fa-user-tie me-2"></i>

                Add New Producer

            </h2>

            <p class="text-white-50 mb-0">

                Add a new producer to the database.

            </p>

        </div>

        <a href="{{ route('Pindex') }}" class="btn btn-light fw-semibold">

            <i class="fas fa-arrow-left me-1"></i>

            Back to Producers

        </a>

    </div>


    <!-- Producer Form -->

    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-bottom p-4">

            <h5 class="fw-bold mb-0">

                <i class="fas fa-user-tie text-primary me-2"></i>

                Producer Information

            </h5>

        </div>


        <div class="card-body p-4">

            <form action="#" method="post">

                <div class="row g-4">


                    <!-- First Name -->

                    <div class="col-md-6">

                        <label for="producer_first_name"
                               class="form-label fw-semibold">

                            First Name

                        </label>

                        <input type="text"
                               id="producer_first_name"
                               name="producer_first_name"
                               class="form-control"
                               placeholder="Enter first name"
                               required>

                    </div>


                    <!-- Last Name -->

                    <div class="col-md-6">

                        <label for="producer_last_name"
                               class="form-label fw-semibold">

                            Last Name

                        </label>

                        <input type="text"
                               id="producer_last_name"
                               name="producer_last_name"
                               class="form-control"
                               placeholder="Enter last name"
                               required>

                    </div>


                    <!-- Date of Birth -->

                    <div class="col-md-6">

                        <label for="producer_date_at_birth"
                               class="form-label fw-semibold">

                            Date of Birth

                        </label>

                        <input type="date"
                               id="producer_date_at_birth"
                               name="producer_date_at_birth"
                               class="form-control"
                               required>

                    </div>


                    <!-- Salary -->

                    <div class="col-md-6">

                        <label for="producer_salary"
                               class="form-label fw-semibold">

                            Salary

                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-light">

                                €

                            </span>

                            <input type="number"
                                   id="producer_salary"
                                   name="producer_salary"
                                   class="form-control"
                                   placeholder="Enter salary"
                                   min="0"
                                   step="0.01"
                                   required>

                        </div>

                    </div>


                    <!-- Email -->

                    <div class="col-12">

                        <label for="producer_email"
                               class="form-label fw-semibold">

                            Email Address

                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-light">

                                <i class="fas fa-envelope"></i>

                            </span>

                            <input type="email"
                                   id="producer_email"
                                   name="producer_email"
                                   class="form-control"
                                   placeholder="Enter email address"
                                   required>

                        </div>

                    </div>


                    <!-- Production Company -->

                    <div class="col-12">

                        <div class="bg-light border rounded-3 p-4">

                            <h5 class="fw-bold mb-3">

                                <i class="fas fa-building text-primary me-2"></i>

                                Production Company

                            </h5>

                            <label for="production_company_id"
                                   class="form-label fw-semibold">

                                Select Production Company

                            </label>

                            <select id="production_company_id"
                                    name="production_company_id"
                                    class="form-select"
                                    required>

                                <option value="" selected disabled>

                                    Select a production company

                                </option>

                                <!-- Production companies go here -->

                            </select>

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

                        Add Producer

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection