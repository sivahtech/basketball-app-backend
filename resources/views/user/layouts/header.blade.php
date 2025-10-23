<!--header>
    <ul class="right_header">
        li class="notification"><i class="material-symbols-outlined">notifications</i> <span class="badge">3</span></li>
        <li class="message"><i class="material-symbols-outlined">mail</i> <span class="badge">3</span></li>
        <li class="dash_dots"><i class="material-symbols-outlined">apps</i></li>
        <li class="profile">
            <img src="{{asset('assets/images/profile.webp')}}" alt="">
            <i class="material-symbols-outlined">keyboard_arrow_down</i>
            <div class="profilemenu_dropdown">
                <div class="promenu_header">
                    <img src="{{asset('assets/images/profile.webp')}}" alt="profile-image">
                    <div class="title">
                        <a href="#">Mateo Luca</a>
                        <span class="designation">Admin</span>
                    </div>
                </div>
                <ul class="promenu_body">
                    <li> <a href="#"><i class="material-symbols-outlined">person</i>My Profile</a></li>
                </ul>
            </div>
        </li>
    </ul>
</header-->
<header>
    <div class="burger_menu mob_menu">
        <span class="top-bar"></span>
        <span class="middle-bar"></span>
        <span class="bottom-bar"></span>
    </div>
    <ul class="right_header">
        @php
            $authUser = Auth::user();
        @endphp

        <li class="profile">
            @if(Auth::user() && $authUser->image)
            <img src="{{asset($authUser->image)}}" alt="Profile Image">
            @else
            <img src="{{asset('assets/images/profile.webp')}}" alt="Profile Image">
            @endif

            <i class="material-symbols-outlined">keyboard_arrow_down</i>

            <div class="profilemenu_dropdown">
                <div class="promenu_header">
                @if(Auth::user() && $authUser->image)
                <img src="{{asset($authUser->image)}}" alt="Profile Image">
                @else
                <img src="{{asset('assets/images/profile.webp')}}" alt="Profile Image">
                @endif
                    <div class="title">
                        <a href="#">{{ $authUser ? $authUser->name : 'Guest' }}</a>
                        <span class="designation">{{ $authUser ? ucfirst($authUser->role) : '' }}</span>
                    </div>
                </div>
                <ul class="promenu_body border-top border-dark pt-2 mt-2">
                    <li>
                        <a href="{{ route('profile.show') }}" class="gap-2">
                            <i class="material-symbols-outlined">person</i> My Profile
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline-flex">
                            @csrf
                            <button type="submit" class="d-inline-flex align-items-center border-0 bg-transparent gap-2">
                                <i class="material-symbols-outlined">logout</i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </li>
                </ul>
           
       
</header>