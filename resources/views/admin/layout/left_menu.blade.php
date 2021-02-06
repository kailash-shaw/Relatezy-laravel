<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                {{-- <div class="sb-sidenav-menu-heading">Core</div> --}}
                <a class="nav-link {{ mainMenuActive('admin/dashboard') }}" href="{{url('admin')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>
                <!--  <div class="sb-sidenav-menu-heading">Interface</div>
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayouts"
                    aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                    Layouts
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="layout-static.html">Static
                            Navigation</a><a class="nav-link" href="layout-sidenav-light.html">Light Sidenav</a>
                    </nav>
                </div>
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="false" aria-controls="collapsePages">
                    <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                    Pages
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseAuth"
                            aria-expanded="false" aria-controls="pagesCollapseAuth">Authentication
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div></a>
                        <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne"
                            data-parent="#sidenavAccordionPages">
                            <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="login.html">Login</a><a
                                    class="nav-link" href="register.html">Register</a><a class="nav-link"
                                    href="password.html">Forgot Password</a></nav>
                        </div>
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseError"
                            aria-expanded="false" aria-controls="pagesCollapseError">Error
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div></a>
                        <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne"
                            data-parent="#sidenavAccordionPages">
                            <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="401.html">401
                                    Page</a><a class="nav-link" href="404.html">404 Page</a><a class="nav-link"
                                    href="500.html">500 Page</a></nav>
                        </div>
                    </nav>
                </div>
            -->

                <div class="sb-sidenav-menu-heading">Menu List</div>

                <a class="nav-link {{ mainMenuActive('admin/group-master') }}"
                    href="{{route('admin.group-master.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Group Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/topic-master') }}"
                    href="{{route('admin.topic-master.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Topic Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/activity-master') }}"
                    href="{{route('admin.activity-master.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Activity Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/moderator-maste') }}"
                    href="{{route('admin.moderator-master.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                    Moderator Manager
                </a>

                <a class="nav-link {{ mainMenuActive('admin/patient-master') }}"
                    href="{{route('admin.patient-master.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-md"></i></div>
                    Patient Manager
                </a>

                <a class="nav-link {{ mainMenuActive('admin/meeting-manager') }}"
                    href="{{route('admin.meeting-manager.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-video"></i></div>
                    Meeting Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/content-manager') }}"
                    href="{{route('admin.content-manager.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-file"></i></div>
                    Content Manager
                </a>

            </div>
        </div>
        {{-- <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            Start Bootstrap
        </div> --}}
    </nav>
</div>
