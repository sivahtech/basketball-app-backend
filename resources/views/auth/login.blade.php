<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">
    <title>Basketball Fantasy App Login</title>
</head>

<body>
    <section class="login" id="bg_car">
        <div class="login_main">
            <div class="form_side">
                 <!-- Error or Success Message -->
                 
                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login.custom') }}">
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
                    <div class="login_heading_group">
                        <h3>Login</h3>
                        <p>Enter your credentials to access your account.</p>
                    </div>
                    <div class="fileds">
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
                        <div class="form_group remember">
                            <label for="remember"><input type="checkbox" id="remember"> Remember Me</label>
                           
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <a href="#">Forgot Password?</a>
                        </div>
                    </div>
                    <input type="submit" value="Login" class="form_control">
                    <div class="bottom_login">
                            Don't have an account? <a href="{{ route('register') }}" class="forgot">Register</a> here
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