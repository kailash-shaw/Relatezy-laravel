<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/x-icon" href="{{url('/')}}/favicon.ico" />

    <title>
        @yield('page_title') - {{env('APP_NAME')}}
    </title>
    @include('moderator.layout.header_css_js')


    @yield('inline_css_cdn')
    @stack('inline_css')
</head>

<body class="sb-nav-fixed">
    @include('moderator.layout.header')

    <div id="layoutSidenav">
        @include('moderator.layout.left_menu')

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid">
                    @yield('page_heading')
                    <hr>

                    @yield('content')
                </div>
            </main>
            @include('moderator.layout.footer')
        </div>


    </div>
    @include('moderator.layout/footer_css_js')

    @include('moderator.layout.notify')


    @yield('inline_js_cdn')

    @stack('inline_js')

</body>

</html>
