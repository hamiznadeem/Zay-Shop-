@extends('layouts.admin')
@section('title')
    ZayShop | Roles | List
@endsection
@section('main')
    <main id="main" class="main">

    <div class="pagetitle">
      <h1>Data Tables</h1>
      <nav>
        <ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
					<li class="breadcrumb-item active">Roles</li>
				</ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Datatables</h5>

              @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
              @endif

              <div class="row">
                <div class="col">
                    <a href="{{ route('roles.create') }}" type="button" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        Add Role
                    </a>
                </div>
              </div>

              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>                                        
                    <th scope="col">Actions</th>                                        
                  </tr>
                </thead>
                <tbody>                    
                    @foreach ($roles as $role)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $role->id }}</td>
                        <td>{{ $role->name }}</td>
                        <td>{{ $role->description }}</td>
                        <td>
                          <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-warning">
                              <i class="bi bi-pencil-square"></i> Edit
                          </a>

                          <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Are you sure you want to delete this role?');">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn-danger">
                                  <i class="bi bi-trash"></i> Delete
                              </button>
                          </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->
@endsection