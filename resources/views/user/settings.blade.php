@extends('user.layouts.main')
@section('content')
<div class="main">
    <h3>Settings</h3>
    <div class="card">
        <div class="card-header">
        <h2> Change Password</h2>
        </div>
        <div class="card-body sett_tabcontent">
            <div class="change-password-card active">

                <form method="POST" action="{{route('userchange.password')}}" enctype="">
                    @csrf
                    <div class="row">
                        <!-- <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="oldpassword" class="form-label">Old Password</label>
                                <input type="password" name="oldpassword" value="" class="form-control" required="">
                            </div>
                        </div> -->
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="newpassword" class="form-label">New Password</label>
                                <input type="password" name="password" value="" class="form-control" required="">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="confirm" class="form-label">Confirm</label>
                                <input type="password" name="password_confirmation" value="" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="btn-box">
                        <button class="btn btn-primary">Update</button>
                        <!-- <a href="" class="">Forgot Password?</a> -->
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    // Tab switching
    document.querySelectorAll('.sett_tabs a').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            const parentLi = this.parentElement;

            // Remove active from all li and a
            document.querySelectorAll('.sett_tabs li').forEach(li => li.classList.remove('active'));
            document.querySelectorAll('.sett_tabs a').forEach(a => a.classList.remove('active'));

            // Add active to clicked li and a
            parentLi.classList.add('active');
            this.classList.add('active');

            // Show the right content
            const target = this.getAttribute('data-tab');
            document.querySelectorAll('.sett_tabcontent > div').forEach(div => {
                div.classList.remove('active');
                if(div.classList.contains(target)) div.classList.add('active');
            });
        });
    });
</script>
@endsection