@extends('user.layouts.main')


@section('content')

<div class="main">
                <h2>Dashboard</h2>
                <div class="dashboard_cards">
                    <div class="card">
                        <a href="{{url('/user/leagues')}}"></a>
                        <div class="dash_img_circle">
                            <span class="material-symbols-outlined">stadium</span>
                        </div>  
                        <h5>All Leagues</h5>
                        <h6 class="numbers"></h6>
                    </div>
                    <div class="card">
                        <a href="{{url('/user/leagues/created')}}"></a>
                        <div class="dash_img_circle">
                            <span class="material-symbols-outlined">sports_basketball</span>
                        </div>  
                        <h5>My Created Leagues</h5>
                        <h6 class="numbers"></h6>
                    </div>
                    <div class="card">
                        <a href="{{url('/user/leagues/my')}}"></a>
                        <div class="dash_img_circle">
                            <span class="material-symbols-outlined">rewarded_ads</span>
                        </div>  
                        <h5>Joined Leagues</h5>
                        <h6 class="numbers"></h6>
                    </div>
                    <div class="card">
                        <a href="{{url('/user/profile')}}"></a>
                        <div class="dash_img_circle">
                            <span class="material-symbols-outlined">person</span>
                        </div>  
                        <h5>Profile</h5>
                    </div>
                    <div class="card">
                        <a href="{{url('/user/settings')}}"></a>
                        <div class="dash_img_circle">
                            <span class="material-symbols-outlined">settings</span>
                        </div>  
                        <h5>Settings</h5>
                    </div>
                </div>
            </div>

@endsection




@section('scripts')

@endsection