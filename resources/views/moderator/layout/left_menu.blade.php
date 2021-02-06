<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                {{-- <div class="sb-sidenav-menu-heading">Core</div> --}}
                <a class="nav-link {{ mainMenuActive('moderator/dashboard') }}" href="{{url('moderator')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>


                <div class="sb-sidenav-menu-heading">Menu List</div>

                <a class="nav-link {{ mainMenuActive('moderator/meeting-list') }} {{ mainMenuActive('moderator/meeting-details') }}"
                    href="{{route('moderator.meetingList')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-video"></i></div>
                    Meeting List
                </a>

            </div>
        </div>

    </nav>
</div>
