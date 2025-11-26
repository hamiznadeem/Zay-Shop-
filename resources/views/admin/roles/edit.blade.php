@extends('layouts.admin')
@section('title')
	ZayShop | Roles | Edit Role
@endsection
@section('main')
	<main id="main" class="main">

		<div class="pagetitle">
			<h1>Edit Role</h1>
			<nav>
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
					<li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
					<li class="breadcrumb-item active">Edit</li>
				</ol>
			</nav>
		</div><!-- End Page Title -->

		<section class="section">
			<div class="row">
				<div class="col-lg-12">

					<div class="card">
						<div class="card-body">
							<h5 class="card-title">Edit Role</h5>

							<!-- Edit Form -->
							<form action="{{ route('roles.update', $role->id) }}" method="POST">
								@csrf
								@method('PUT')

								<div class="row mb-3">
									<label for="name" class="col-sm-2 col-form-label">Name</label>
									<div class="col-sm-10">
										<input type="text" id="name" name="name" class="form-control" value="{{ old('name', $role->name) }}">
									</div>
								</div>

								<div class="row mb-3">
									<label for="description" class="col-sm-2 col-form-label">Description</label>
									<div class="col-sm-10">
										<textarea class="form-control" id="description" name="description" style="height: 100px">{{ old('description', $role->description) }}</textarea>
									</div>
								</div>

								<div class="row mb-3">
									<label for="is_active" class="col-sm-2 col-form-label">Active</label>
									<div class="col-sm-10 d-flex align-items-center">
										<input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $role->is_active) ? 'checked' : '' }}>
									</div>
								</div>

								<div class="row mb-3">
									<label class="col-sm-2 col-form-label">Submit Request</label>
									<div class="col-sm-10">
										<button type="submit" class="btn btn-primary">Update</button>
										<a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
									</div>
								</div>

							</form><!-- End Edit Form -->

						</div>
					</div>

				</div>
			</div>
		</section>

	</main><!-- End #main -->
@endsection
