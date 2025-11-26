@extends('layouts.admin')
@section('title')
	ZayShop | User | Edit User
@endsection
@section('main')
	<main id="main" class="main">

		<div class="pagetitle">
			<h1>Edit Role</h1>
			<nav>
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
					<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
					<li class="breadcrumb-item active">Edit</li>
				</ol>
			</nav>
		</div><!-- End Page Title -->

		<section class="section">
			<div class="row">
				<div class="col-lg-12">

					<div class="card">
						<div class="card-body">
							<h5 class="card-title">Edit User</h5>

						<!-- Edit Form -->
						<form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
							@csrf
							@method('PUT')								<div class="row mb-3">
                                    <label for="name" class="col-sm-2 col-form-label">Name</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="email" class="col-sm-2 col-form-label">Email</label>
                                    <div class="col-sm-10">
                                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- <div class="row mb-3">
                                    <label for="password" class="col-sm-2 col-form-label">Password</label>
                                    <div class="col-sm-10">
                                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" value="{{ old('password', $user->password) }}">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="password_confirmation" class="col-sm-2 col-form-label">Confirm Password</label>
                                    <div class="col-sm-10">
                                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" value="{{ old('password_confirmation') }}">
                                        @error('password_confirmation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> --}}

                                <div class="row mb-3">
                                    <label for="role_id" class="col-sm-2 col-form-label">Role</label>
                                    <div class="col-sm-10">
                                        <select id="role_id" name="role_id" class="form-control @error('role_id') is-invalid @enderror">
                                            <option value="">Select Role</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('role_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="profile_pic" class="col-sm-2 col-form-label">Profile Pic</label>
                                    <div class="col-sm-10 d-flex">
                                        <img class="rounded-circle" height="70px" src="{{ asset('storage/profile_pics/' . $user->profile_pic) }}" alt="{{ $user->name }}">
                                        <input type="file" id="profile_pic" name="profile_pic" class="form-control">
                                    </div>
                                </div>

								<div class="row mb-3">
									<label class="col-sm-2 col-form-label">Submit Request</label>
									<div class="col-sm-10">
										<button type="submit" class="btn btn-primary">Update</button>
										<a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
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
