<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand" href="{{url('/')}}">
        <!-- {{env('APP_NAME')}} --><img src="{{asset('assets')}}/img/logo-admin-white.png"
            style="max-height:40px"></a><button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle"
        href="#"><i class="fas fa-bars"></i></button>
    <!-- Navbar Search-->
    <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
        <div class="input-group">
            @if (!is_null(Auth::guard('moderator')->user()->last_signedin_date))
            <span class="text-center text-white">Last Login Time :
                {{
                    date('M d, Y h:i A', strtotime(Auth::guard('moderator')->user()->last_signedin_date)))
                    // \Carbon\Carbon::create( Auth::guard('admin')->user()->last_signedin_date)->diffForHumans()      
                }}
            </span>
            @endif
        </div>
    </form>
    <!-- Navbar-->
    <ul class="navbar-nav ml-auto ml-md-0">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="userDropdown" href="#" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>

            @if (Auth::guard('moderator')->check())
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                {{-- @if (!is_null(Auth::guard('moderator')->user()->last_signedin_date))
                <a class="dropdown-item">Logged In :
                    {{
                       \Carbon\Carbon::create( Auth::guard('moderator')->user()->last_signedin_date)->diffForHumans()
                      
                    }}
                </a>
                @endif

                <div class="dropdown-divider"></div> --}}
                <a class="dropdown-item" href="{{route('moderator.modChangePassword')}}">Change Password</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{route('moderator.modProfile')}}">Profile Setting</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{route('moderator.modLogout')}}">Logout</a>
            </div>

            @endif

        </li>
    </ul>
</nav>
