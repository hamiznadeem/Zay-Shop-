@extends('layouts.admin')
@section('title')
    ZayShop | Roles | Add New Role
@endsection
@section('main')
    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Create Role</h1>
            <nav>
                <ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
					<li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
					<li class="breadcrumb-item active">Create</li>
				</ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">New Role Details</h5>

                            <!-- General Form Elements -->
                            <form action="{{ route('roles.store') }}" method="POST">
                                @csrf
                                <div class="row mb-3">
                                    <label for="name" class="col-sm-2 col-form-label">Name</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="name" name="name" class="form-control">
                                    </div>
                                </div>
                           
                                <div class="row mb-3">
                                    <label for="description" class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" id="description" name="description" style="height: 100px"></textarea>
                                    </div>
                                </div>

                                <div class="row mb-3">
									<label for="is_active" class="col-sm-2 col-form-label">Active</label>
									<div class="col-sm-10 d-flex align-items-center">
										<input type="checkbox" id="is_active" name="is_active" value="1">
									</div>
								</div>
                                

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Submit Request</label>
                                    <div class="col-sm-10">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>

                            </form><!-- End General Form Elements -->

                        </div>
                    </div>

                </div>                
            </div>
        </section>

    </main><!-- End #main -->
@endsection
