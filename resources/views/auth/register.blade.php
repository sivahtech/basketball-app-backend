<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">
    <title>Basketball Fantasy App -Register</title>
</head>

<body>
    <section class="login" id="bg_car">
        <div class="login_main">
            <div class="form_side">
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
                <!-- Login Form -->
                <form method="POST" action="{{ route('register.custom') }}">
                    @csrf
                    <div class="login_heading_group">
                        <h3>Register</h3>
                        <!-- <p>Enter your credentials to access your account.</p> -->
                    </div>
                    <div class="fileds">

                        <div class="form_group">
                            <label for="">Name</label>
                            <input type="text" class="form_control" placeholder="Enter your name" name="name" id="name" autocomplete="email" value="{{ old('email') }}" r>
                            @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="form_group">
                            <label for="">Email</label>
                            <input type="email" class="form_control" placeholder="Enter your email" name="email" id="email" autocomplete="email" value="{{ old('email') }}" r>
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form_group">
                            <label for="">Password</label>
                            <input type="password" placeholder="*************" class="form_control" name="password" id="pass">
                        </div>

                        <div class="form_group">
                            <label for="">Confirm Password</label>
                            <input type="password" placeholder="*************" class="form_control" name="password_confirmation" id="password_confirmation">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <input type="submit" value="Register" class="form_control">
                    <div class="bottom_login">
                            Already have an account? <a href="{{ route('login') }}" class="forgot">Login</a> here
                    </div>
                </form>
            </div>
            <div class="img_side">
                <div class="login_imgs">
                    <img src="assets/images/draft-madnesslogo.png" class="car_img" alt="">
                </div>
            </div>
        </div>
    </section>
</body>
<script src="assets/js/custom.js" type="text/js" rel="javascript"></script>

</html>