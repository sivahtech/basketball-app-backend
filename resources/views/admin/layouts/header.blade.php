<header>
    <div class="burger_menu mob_menu">
        <span class="top-bar"></span>
        <span class="middle-bar"></span>
        <span class="bottom-bar"></span>
    </div>
    <ul class="right_header">
        <li class="profile">
            <img src="{{asset('assets/images/profile.webp')}}" alt="">
            <i class="material-symbols-outlined">keyboard_arrow_down</i>
            <div class="profilemenu_dropdown" style="display: none;">
                <div class="promenu_header">
                    <img src="{{asset('assets/images/profile.webp')}}" alt="Profile Image">
                    <div class="title">
                        <a href="#">Draft Madness</a>
                        <span class="designation">Admin</span>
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