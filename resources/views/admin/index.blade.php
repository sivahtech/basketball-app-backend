@extends('admin.layouts.main')


@section('content')

    <div class="main">
        <h2>Dashboard</h2>
        <div class="adm_dash dashboard_cards">
            <div class="card">
                <a href="{{ route('users.index') }}"></a>
                <div class="dash_img_circle">
                    <span class="material-symbols-outlined">stadium</span>
                </div>  
                <div>
                    <h4>All Users</h4>
                    <h6 class="numbers">20</h6>
                </div>
            </div>
            <div class="card">
                <a href="{{ route('admin.leagues.index') }}"></a>
                <div class="dash_img_circle">
                    <span class="material-symbols-outlined">sports_basketball</span>
                </div>  
                <div>
                    <h4>My Leagues</h4>
                    <h6 class="numbers">5</h6>
                </div>
            </div>
            <div class="card">
                <a href="#"></a>
                <div class="dash_img_circle">
                    <span class="material-symbols-outlined">rewarded_ads</span>
                </div>  
                <div>
                    <h4>All Teams</h4>
                    <h6 class="numbers">7</h6>
                </div>
            </div>
            <div class="card">
                <a href="{{ route('profile.show') }}"></a>
                <div class="dash_img_circle">
                    <span class="material-symbols-outlined">person</span>
                </div>  
                <div>
                    <h4>Profile</h4>
                </div>
            </div>
            <div class="card">
                <a href="{{ route('user.settings') }}"></a>
                <div class="dash_img_circle">
                    <span class="material-symbols-outlined">settings</span>
                </div>  
                <div>
                    <h4>Settings</h4>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#simpletable').DataTable({
            responsive: true,
            initComplete: function() {
                $('#simpletable').wrap('<div class="OverXTable overflow-x-auto"></div>');
            }
        });
    });
</script>
@endsection