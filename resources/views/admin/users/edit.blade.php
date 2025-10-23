@extends('admin.layouts.main')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<div class="main">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0 fs-4">User Edit</h4>
                </div>
                <div class="card-body card_form">
                    <form method="POST" action="{{ route('users.update') }}">
                        <!-- Form Builder: Starts -->
                        <div class="row mx-0">
                            <!-- Error or Success Message -->
                            @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                            @endif
                            @if (Session::has('message'))
                            <p class="alert alert-info">{{ Session::get('message') }}</p>
                            @endif
                            @if (Session::has('success'))
                            <p class="alert alert-info">{{ Session::get('success') }}</p>
                            @endif
                            @csrf
                            <input type="hidden" name="user_id" value="{{$user->id}}">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="username" class="form-label">Name</label>
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $user->name ?? old('name') }}" required>
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="username" class="form-label">Email</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $user->email ?? old('email') }}" required>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <!-- <div class="float-end">
                                        <a href="auth-pass-reset-basic.html" class="text-muted">Forgot password?</a>
                                        </div> -->
                                    <label class="form-label" for="password-input">Password</label>
                                    <div class="position-relative auth-pass-inputgroup">
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="username" class="form-label">User Role </label>
                                    <select name="role" required class="form-select">
                                        <option value="" disabled>Select option</option>
                                        <option value="user"> User </option>
                                        <option value="admin"> Admin </option>
                                    </select>
                                    @error('role')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="text-end col-12">
                                <button type="submit" id="saveAppearance" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </form>
                    <!-- Form Builder: Ends -->
                </div>
            </div>
        </div>
@endsection