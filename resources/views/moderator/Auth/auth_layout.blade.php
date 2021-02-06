<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>
        @yield('page_title')
    </title>

    <link rel="icon" type="image/x-icon" href="{{url('/')}}/favicon.ico" />

    @include('moderator.layout.header_css_js')

    @yield('page_css_cdn')
    @stack('page_inline_css')

</head>

<body class="bg-primary login-bg"
    style="background-image: url('{{url("assets/img/older-man-min.png")}}') !important;  background-repeat: no-repeat; background-size: cover; background-position: 0 0;">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            @yield('page_content')
        </div>
        <div id="layoutAuthentication_footer">
            @include('moderator.layout.footer')
        </div>
    </div>
    @include('moderator.layout.footer_css_js')


    @yield('page_js_cdn')

    @stack('page_inline_js')

</body>

</html>
