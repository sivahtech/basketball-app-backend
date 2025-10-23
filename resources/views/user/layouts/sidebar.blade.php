<aside>
    <div class="brand_upper">
        <a href="#" class="brandlogo_div">
            <img src="{{asset('assets/images/draft-madnesslogo.png')}}" alt="" class="sidebarlogo">
            <p class="logo_title">Draft Madness</p>
        </a>
        <div class="burger_menu">
            <span class="top-bar"></span>
            <span class="middle-bar"></span>
            <span class="bottom-bar"></span>
        </div>
    </div>

    <ul class="sidenav">
        <!-- Dashboard -->
        <li class="test">
            <a href="{{route('user.dashboard')}}" class="gap-2">
                <i class="material-symbols-outlined">dashboard</i> User Dashboard
            </a>
        </li>

        <!-- Leagues Collapse Toggle -->
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center justify-content-between mb-1" data-bs-toggle="collapse" href="#leaguesCollapse" role="button" aria-expanded="false" aria-controls="leaguesCollapse">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">sports_basketball</span> User Leagues
                </div>
                <span class="material-symbols-outlined toggle-icon transition">expand_more</span>
            </a>

            <!-- Collapsible Content -->
            <div class="collapse ps-3" id="leaguesCollapse">
                <ul class="list-unstyled py-2">
                    <li>
                        <a class="d-flex align-items-center gap-2 nav-link" href="/user/leagues">
                            <span class="material-symbols-outlined">format_list_bulleted</span> All Leagues
                        </a>
                    </li>
                    <li>
                        <a class="d-flex align-items-center gap-2 nav-link" href="/user/leagues/created">
                            <span class="material-symbols-outlined">edit_square</span> My Created Leagues
                        </a>
                    </li>
                    <li>
                        <a class="d-flex align-items-center gap-2 nav-link" href="/user/leagues/my">
                            <span class="material-symbols-outlined">group</span> Joined Leagues
                        </a>
                    </li>
                    
                </ul>
            </div>
        </li>

        <li>
            <a class="gap-2" href="{{url('/user/profile')}}">
                <i class="material-symbols-outlined">person</i> Profile
            </a>
        </li>

        <li class="test">
            <a href="{{url('/user/settings')}}" class="gap-2">
            <i class="material-symbols-outlined">settings</i> Settings
            </a>
        </li>

       
    </ul>

    <form method="POST" action="{{ route('logout') }}" class="signoutform">
        @csrf
        <button type="submit" class="btn text-white">
            <i class="material-symbols-outlined">logout</i>
            <span>Sign Out</span>
        </button>
    </form>
</aside>
