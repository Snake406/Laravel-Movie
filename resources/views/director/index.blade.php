@extends('layouts.main')

@section('content')
    <main class="py-5">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
                <div class="card-header card-title">
                  <div class="d-flex align-items-center">
                    <h2 class="mb-0">All Producers</h2>
                    <div class="ml-auto">
                      <a href={{route('Mcreate')  }} class="btn btn-success"><i class="fa fa-plus-circle"></i> Add New</a>
                    </div>
                  </div>
                </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6"></div>
                  <div class="col-md-6">
                    <div class="row">
                      <div class="col">
                        <div class="input-group mb-3">
                           <select name="company_id" class="custom-select">
                            <option value="" selected>All Companies</option>
                                                        
                              @foreach ($producers->unique() as $producer)
                                <option
                                    value="{{ $producer->id }}">
                                    {{ $producer->production_company_id->id->company_name }}
                                </option>
                              @endforeach
                              


                          </select>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <table class="table table-striped table-hover">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">First Name</th>
                      <th scope="col">Last Name</th>
                      <th scope="col">Email</th>
                      <th scope="col">Date Of Birth</th>
                      <th scope="col">Salary</th>
                      <th scope="col">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                  @if (session('success'))
                      <div class="alert alert-success">
                          {{ session('success') }}
                      </div>
                  @endif
                    



                  </tbody>
        
                </table> 
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
|

@endsection
