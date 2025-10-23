@extends('user.layouts.main')


@section('content')
<div class="main d-none">
    <h2>My Profile</h2>
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="form_fields_group">
        @csrf

        <!-- Name -->
        <div class="form_group half">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                class="form_control">
        </div>

        <!-- Email -->
        <div class="form_group half">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                class="form_control">
        </div>

        <!-- Status -->
        <div class="form_group half">
            <label>Status</label>
            <input type="text" name="status" value="{{ old('status', Auth::user()->status) }}"
                class="form_control">
        </div>

        <!-- Phone -->
        <div class="form_group half">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                class="form_control">
        </div>

        <!-- Address -->
        <div class="form_group">
            <label>Address</label>
            <input type="text" name="address" value="{{ old('address', Auth::user()->address) }}"
                class="form_control">
        </div>

        <!-- City, State, Country -->
        <div class="form_fields_group">
            <div class="form_group one_third">
                <label>City</label>
                <input type="text" name="city" value="{{ old('city', Auth::user()->city) }}"
                    class="form_control">
            </div>
            <div class="form_group one_third">
                <label>State</label>
                <input type="text" name="state" value="{{ old('state', Auth::user()->state) }}"
                    class="form_control">
            </div>
            <div class="form_group one_third">
                <label>Country</label>
                <input type="text" name="country" value="{{ old('country', Auth::user()->country) }}"
                    class="form_control">
            </div>
        </div>

        <!-- ZIP, Nationality, Contact -->
        <div class="form_fields_group">
            <div class="form_group one_third">
                <label>ZIP</label>
                <input type="text" name="zip" value="{{ old('zip', Auth::user()->zip) }}"
                    class="form_control">
            </div>
            <div class="form_group one_third">
                <label>Nationality</label>
                <input type="text" name="nationality" value="{{ old('nationality', Auth::user()->nationality) }}"
                    class="form_control">
            </div>
            <div class="form_group one_third">
                <label>Contact</label>
                <input type="text" name="contact" value="{{ old('contact', Auth::user()->contact) }}"
                    class="form_control">
            </div>
        </div>

        <!-- Profile Image -->
        

        <!-- Submit Button -->
        <div class="form_submit_end">
            <button type="submit" class="btn">Update Profile</button>
        </div>
    </form>
</div>

<div class="main">
    <h2>My Profile</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-lg">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Update Profile</h4>
            <a href="{{ back()->getTargetUrl() }}" class="back_btn">
                <span class="material-symbols-outlined mr-1 fs-16">arrow_back</span> Back
            </a>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf

                <!-- Row 1: Name & Email -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="form-control" required>
                        </div>
                    </div>
                    <!-- <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" name="status" value="{{ old('status', Auth::user()->status) }}" class="form-control">
                        </div>
                    </div> -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <!-- Row 3: Address (single column) -->
                        <div class="form-group">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" name="address" value="{{ old('address', Auth::user()->address) }}" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label for="city" class="form-label">City</label>
                            <input type="text" name="city" value="{{ old('city', Auth::user()->city) }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label for="state" class="form-label">State</label>
                            <input type="text" name="state" value="{{ old('state', Auth::user()->state) }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label for="country" class="form-label">Country</label>
                            <input type="text" name="country" value="{{ old('country', Auth::user()->country) }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label for="zip" class="form-label">ZIP</label>
                            <input type="text" name="zip" value="{{ old('zip', Auth::user()->zip) }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label for="nationality" class="form-label">Nationality</label>
                            <input type="text" name="nationality" value="{{ old('nationality', Auth::user()->nationality) }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label for="contact" class="form-label">Contact</label>
                            <input type="text" name="contact" value="{{ old('contact', Auth::user()->contact) }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <!-- Profile Image Upload -->
                        <div class="form-group">
                            <label for="profile_image" class="form-label">Profile Image</label>
                            <input type="file" name="profile_image" class="form-control" accept="image/*">
                        </div>
                       
                    </div>
                    <div class="col-md-4 mb-3">
                        <!-- <div class="form-group"> -->
                            @if(Auth::user() && Auth::user()->image)
                            <img src="{{asset(Auth::user()->image)}}" alt="Profile Image" width="50" height="50" class="profile_photo">
                            @endif
                        <!-- </div> -->
                    </div>
                    <div class="col-12 text-end">
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
