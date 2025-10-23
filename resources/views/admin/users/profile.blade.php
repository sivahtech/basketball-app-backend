@extends('admin.layouts.main')

@section('content')

<div class="main">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0 fs-4">Profile Edit</h4>
                        </div>
                        <div class="card-body">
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
                                    <form action="{{ route('users.update') }}" method="POST" enctype="multipart/form-data">
                                         @csrf
                                        <input type="hidden" name="user_id" value="{{$user->id}}">
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Name</label>
                                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $user->name ?? old('name') }}" required>
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="username" class="form-label">Email</label>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $user->email ?? old('email') }}" required>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="password-input">Password</label>
                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="image">Profile Image</label>
                                            <input type="file" name="image" accept="image/*">
                                            @if(!empty($user->image))
                                            <img class="rounded-circle header-profile-user" src="{{ asset($user->image) }}" alt="Header Avatar">
                                            @endif
                                            @error('image')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $image }}</strong>
                                                </span>
                                            @enderror
                                            
                                        </div>
                                        

                                        <input type="hidden" name="role" value={{ is_array($userRoles) && count($userRoles) > 0 ? $userRoles[0] : '' }}> 

                                        <button type="submit" class="btn btn-success btn-label"><i class="ri-check-double-line label-icon align-middle fs-16 me-2"></i> Update</button>
                                    </form>
                             </div>

                            <!-- Form Builder: Ends -->
                        </div>
                    </div>
                </div>
@endsection