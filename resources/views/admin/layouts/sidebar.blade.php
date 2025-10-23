<aside>
    <div class="brand_upper">
        <a href="#" class="brandlogo_div">
            <img src="{{asset('assets/images/draft-madnesslogo.png')}}" alt="Logo" class="sidebarlogo">
            <p class="logo_title">Draft Madness</p>
        </a>
        <div class="burger_menu">
            <span class="top-bar"></span>
            <span class="middle-bar"></span>
            <span class="bottom-bar"></span>
        </div>
    </div>
    <ul class="sidenav">
        <li>
            <a href="{{route('admin.dashboard')}}" class="gap-2"><i class="material-symbols-outlined">dashboard</i>Admin Dashboard</a>
        </li>
        <li>
            <a href="{{route('users.index')}}" class="gap-2"> <span class="material-symbols-outlined">account_circle</span> Users List</a>
        </li>
        </li>
        <!-- Leagues Collapse -->
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center justify-content-between mb-1" data-bs-toggle="collapse" href="#leaguesCollapse" role="button" aria-expanded="false" aria-controls="leaguesCollapse">
                <span class="d-flex align-items-center">
                <span class="material-symbols-outlined me-2">sports_basketball</span> User Leagues
                </span>
                <span class="material-symbols-outlined collapse-icon transition">expand_more</span>
            </a>
            <div class="collapse ps-4" id="leaguesCollapse">
                <ul class="nav flex-column py-2">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="/admin/leagues">
                        <span class="material-symbols-outlined">format_list_bulleted</span> All Leagues
                        </a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center justify-content-between mb-1" data-bs-toggle="collapse" href="#pagesCollapse" role="button" aria-expanded="false" aria-controls="pagesCollapse">
                <span class="d-flex align-items-center">
                <span class="material-symbols-outlined me-2">draft</span> Pages
                </span>
                <span class="material-symbols-outlined collapse-icon transition">expand_more</span>
            </a>
            <div class="collapse ps-4" id="pagesCollapse">
                <ul class="nav flex-column py-2">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="{{route('create.page')}}">
                            <span class="material-symbols-outlined">add</span> Add New
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="{{route('all.pages')}}">
                            <span class="material-symbols-outlined">tab_group</span> View Pages
                        </a>
                    </li>
                </ul>
            </div>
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