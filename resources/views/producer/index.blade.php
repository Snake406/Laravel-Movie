@extends('layouts.main')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">


        <!-- Card Header -->

        <div class="card-header bg-secondary text-white p-4">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3">

                <h2 class="fw-bold mb-0">

                    <i class="fas fa-user-tie me-2"></i>

                    All Producers

                </h2>

                <a href={{route('Pcreate') }} class="btn btn-success">

                    <i class="fas fa-plus-circle me-1"></i>

                    Add Producer

                </a>

            </div>

        </div>


        <!-- Company Filter -->

        <div class="card-body p-4">

            <div class="row justify-content-end">

                <div class="col-md-4">

                    <select name="production_company_id"
                            id="production_company_id"
                            class="form-select form-select-md">

                            <option value="" selected>All Companies</option>
                                                        
                              @foreach ($producers->unique() as $producer)
                                <option
                                    value="{{ $producer->production_company->id }}">
                                    {{ $producer->production_company->company_name }}
                                </option>
                              @endforeach

                    </select>

                </div>

            </div>

        </div>
        <!-- Producers Table -->

        <div class="table-responsive">

            <table class="table table-striped table-hover
                          align-middle border-top mb-0">

                <thead class="bg-white">

                    <tr>

                        <th scope="col">#</th>

                        <th scope="col">First Name</th>

                        <th scope="col">Last Name</th>

                        <th scope="col">Email</th>

                        <th scope="col">Company</th>

                        <th scope="col" class="text-center">

                            Actions

                        </th>

                    </tr>

                </thead>

                <tbody>

                    <!-- Add your foreach here -->
                    @foreach ($producers->unique() as $producer)
                    


                    <tr>

                        <td>{{$producer->id}}</td>
                        <td>{{$producer->producer_first_name}}</td>
                        <td>{{$producer->producer_last_name}}</td>
                        <td>{{$producer->email}}</td>
                        <td>{{$producer->production_company->company_name}}</td>

                        <td>

                            <div class="d-flex justify-content-center gap-2">

                                <a href="#"
                                   class="btn btn-primary btn-sm">

                                    <i class="fas fa-eye me-1"></i>

                                    Details

                                </a>

                                <a href="#"
                                   class="btn btn-outline-secondary btn-sm">

                                    <i class="fas fa-edit me-1"></i>

                                    Edit

                                </a>

                                <a href="#"
                                   class="btn btn-outline-danger btn-sm">

                                    <i class="fas fa-trash me-1"></i>

                                    Delete

                                </a>

                            </div>

                        </td>

                    </tr>

                    @endforeach
                    <!-- End foreach here -->

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection