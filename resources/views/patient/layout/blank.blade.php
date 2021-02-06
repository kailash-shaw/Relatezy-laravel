<!DOCTYPE html>
<html lang="en-us">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" shrink-to-fit="no" />
    <title>@yield('page_title') - {{env('APP_NAME')}}</title>
    @include('patient.layout.header_css')
    @yield('extra_css_cdn')
    @stack('inline_css')

</head>

<body>
    <div class="bodyCont">
        <header class="siteHeader">
            <div class="container">
                <div class="row no-gutters align-items-center">
                    <div class="col-4 col-sm-4 col-md-5">
                        <div class="logo">
                            <a href="{{url('home')}}"><img src="{{url('frontend_patients')}}/images/logo-w.png"
                                    class="img-fluid" /></a>
                        </div>
                    </div>
                    <div class="col-8 col-sm-8 col-md-7">
                        @if (Auth::guard('patient')->check())

                        <div class="rightMenu">
                            <ul>
                                <li>
                                    <a href="{{url('favorites')}}" class="btn btn-info"><i
                                            class="fa fa-heart d-sm-none"></i>
                                        <span class="d-none d-sm-block">Modify Favorites</span></a>
                                </li>

                                @if ($meetingCount>0)

                                <li>
                                    <a href="{{url('my-meetings')}}"><img
                                            src="{{url('frontend_patients')}}/images/notification.png" />
                                        <span class="notifyNum">{{$meetingCount}}</span>
                                    </a>
                                </li>
                                @endif
                                <li>
                                    <a href="javascript:void(0);" class="menuBtn"><img
                                            src="{{url('frontend_patients')}}/images/menu-icon.png"></a>
                                </li>
                            </ul>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
            <div class="slideMenu">
                <div class="closeBtn"><img src="{{url('frontend_patients')}}/images/close-icon.png" /></div>
                @include('patient.layout.slide_menu')
            </div>
        </header>
        <main class="mainCont">

            @yield('page_breadcrumb')

            @yield('page_content')

        </main>

        <footer class="siteFooter">
            @include('patient.layout.footer')

            @include('patient.layout.footer_js')
        </footer>
    </div>

    @yield('extra_js_cdn')
    @stack('inline_js')
</body>

</html>
