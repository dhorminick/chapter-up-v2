<!DOCTYPE html>
<html>

<!-- Mirrored from creativelayers.net/themes/jobhunt-html/index7.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Aug 2022 12:22:04 GMT -->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="CreativeLayers">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <base href="{{\URL::to('/')}}">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap-grid.css" />
    <link rel="stylesheet" href="assets/css/icons.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/responsive.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/chosen.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/colors/colors.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/creditly.css" />
    <link rel="stylesheet" href="../../../maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="css/question.css">

</head>
<body>

{{--<div class="page-loading">--}}
{{--    <img src="assets/images/loader.gif" alt="" />--}}
{{--    <span>Skip Loader</span>--}}
{{--</div>--}}

<div class="theme-layout" id="scrollup">

    <div class="responsive-header four">
        <div class="responsive-menubar">
            <div class="res-logo"><a href="index-2.html" title=""><img src="img/logo-with-text-dark.png" alt="" style="width: 100px" /></a></div>
            <div class="menu-resaction">
                <div class="res-openmenu">
                    <img src="assets/images/icon5.png" alt="" /> Menu
                </div>
                <div class="res-closemenu">
                    <img src="assets/images/icon6.png" alt="" /> Close
                </div>
            </div>
        </div>
        <div class="responsive-opensec">
            <div class="btn-extars">

                <ul class="account-btns">
                    <!-- For Doctor Sign Up -->
                    <li class="signup-popup"><a title="" href="{{ route('doctor.register') }}"><i class="la la-key"></i> Sign Up As Professional</a></li>
                    <li class="signup-popup"><a title="" href="{{ route('client.register') }}"><i class="la la-key"></i> Sign Up</a></li>
                    <li class="signin-popup"><a title="" href="{{ url('client') }}"><i class="la la-external-link-square"></i> Login</a></li>
                </ul>
            </div><!-- Btn Extras -->
            <div class="responsivemenu tab-hover">
                <ul class="">
                    <li class="">
                        <a href="{{ url('index.home') }}" title="">Home</a>
                    </li>
                    <li class="">
                        <a href="{{ route('index.about') }}" title="">About Us</a>
                    </li>
                    <li class="">
                        <a href="{{ route('index.meet') }}" title="">Meet Our Professional</a>
                    </li>
                    <li class="">
                        <a href="{{ route('index.price') }}" title="">Pricing</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <header class="style4">
        <div class="menu-sec">
            <div class="container">
                <div class="logo">
                    <a href="#" title=""><img src="img/logo-with-text-dark.png" alt="" style="width: 100px" /></a>
                </div><!-- Logo -->
                <div class="btn-extars">
                    <ul class="account-btns">
                        <!-- Sign Up as A Doctor -->
                        <li class=""><a href="{{ route('doctor.register') }}" title="">Sign Up As A Professional</a></li>
                        <!-- SignUp as A Client -->
                        <li class=""><a href="{{ route('client.register') }}"  title="">Sign Up</a></li>
                        <li class=""><a href="{{ url('client') }}" title="">Login</a></li>
                    </ul>
                </div><!-- Btn Extras -->
                <nav class="tab-hover">
                    <ul>
                        <li class="">
                            <a href="{{ route('index.home') }}" title="">Home</a>
                        </li>
                        <li class="">
                            <a href="{{ route('index.about') }}" title="">About Us</a>
                        </li>
                        <li class="">
                            <a href="{{ route('index.meet') }}" title="">Meet Our Professional </a>
                        </li>
                        <li class="">
                            <a href="{{ route('index.price') }}" title="">Pricing</a>
                        </li>
                    </ul>
                </nav><!-- Menus -->
            </div>
        </div>
    </header>
