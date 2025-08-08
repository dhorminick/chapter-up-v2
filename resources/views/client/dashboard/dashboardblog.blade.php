<!DOCTYPE html>
<html class="loading semi-dark-layout" lang="en" data-layout="semi-dark-layout" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="description" content="Vuexy admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Vuexy admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- <title>@yield('tital')</title> -->
    <title>User</title>
    <link rel="apple-touch-icon" href="{{asset('img/chup.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('img/chup.png')}}">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/vendors/css/vendors.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/vendors/css/charts/apexcharts.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/vendors/css/extensions/toastr.min.css')}}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/bootstrap.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/bootstrap-extended.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/colors.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/components.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/themes/dark-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/themes/bordered-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/themes/semi-dark-layout.css')}}">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/core/menu/menu-types/vertical-menu.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/pages/dashboard-ecommerce.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/plugins/charts/chart-apex.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/plugins/extensions/ext-component-toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/pages/page-blog.css')}}">
    <!-- END: Page CSS-->

    <!-- CometChat widget -->
    <script defer src="https://widget-js.cometchat.io/v3/cometchatwidget.js"></script>
    <!-- CometChat widget end -->
    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
    <!-- END: Custom CSS-->
    <style>
        .footer {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            text-align: center;
        }
    </style>

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="">

    {{-- Header --}}
    @include('client.dashboard.includes.header')
    {{-- /Header --}}

    {{-- Navbar --}}
    @include('client.dashboard.includes.navbar')
    {{-- /Navbar --}}
    <!-- BEGIN: Main Menu-->
    <!-- BEGIN: Content-->
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">Blog List</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Dashboard</a>
                                    </li>
                                    </li>
                                    <li class="breadcrumb-item active">Blog List
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <div class="dropdown">
                            <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i data-feather="grid"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="#"><i class="me-1" data-feather="check-square"></i><span class="align-middle">Todo</span></a><a class="dropdown-item" href="#"><i class="me-1" data-feather="message-square"></i><span class="align-middle">Chat</span></a><a class="dropdown-item" href="#"><i class="me-1" data-feather="mail"></i><span class="align-middle">Email</span></a><a class="dropdown-item" href="#"><i class="me-1" data-feather="calendar"></i><span class="align-middle">Calendar</span></a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-detached content-left">
                <div class="content-body">
                    <!-- Blog List -->
                    <div class="blog-list-wrapper">
                        <!-- Blog List Items -->
                        <div class="row">



                                    @foreach($data as $blog)
                            <div class="col-md-6 col-12">
                                <div class="card">
                                    <a href="{{ url('blog-detail/'.$blog->id) }}">
                                        <img class="card-img-top img-fluid" src="{{$blog->image}}" alt="Blog Post pic" />
                                    </a>
                                    <div class="card-body">
                                        <h4 class="card-title">
                                            <a href="{{ url('blog-detail/'.$blog->id) }}" class="blog-title-truncate text-body-heading">{{$blog->title}}</a>
                                        </h4>
                                        <div class="d-flex">
                                            <div class="avatar me-50">
                                                <img src="../../../app-assets/images/portrait/small/avatar-s-7.jpg" alt="Avatar" width="24" height="24" />
                                            </div>
                                            <div class="author-info">
                                                <small class="text-muted me-25">by</small>
                                                <small><a href="#" class="text-body">Ghani Pradita</a></small>
                                                <span class="text-muted ms-50 me-25">|</span>
                                                <small class="text-muted">Jan 10, 2020</small>
                                            </div>
                                        </div>
                                        <div class="my-1 py-25">
                                            <a href="#">
                                                <span class="badge rounded-pill badge-light-info me-50">Quote</span>
                                            </a>
                                            <a href="#">
                                                <span class="badge rounded-pill badge-light-primary">Fashion</span>
                                            </a>
                                        </div>
                                        <p class="card-text blog-content-truncate">
                                            @php
                                            $notes = mb_strimwidth(strip_tags($blog->description), 0, 100, "....");

                                            @endphp
                                            {!! $notes !!}
                                        </p>
                                        <hr />
                                        <div class="d-flex justify-content-between align-items-center">

                                            <a href="{{ url('blog-detail/'.$blog->id) }}" class="fw-bold">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach


                        </div>
                        <!--/ Blog List Items -->
                    </div>
                    <!--/ Blog List -->

                </div>
            </div>
            <div class="sidebar-detached sidebar-right">
                <div class="sidebar">
                    <div class="blog-sidebar my-2 my-lg-0">
                        <!-- Search bar -->
                        {{-- <div class="blog-search">
                         <div class="input-group input-group-merge">
                             <input type="text" class="form-control" placeholder="Search here" />
                             <span class="input-group-text cursor-pointer">
                                 <i data-feather="search"></i>
                             </span>
                         </div>
                     </div> --}}
                        <!--/ Search bar -->

                        <!-- Recent Posts -->
                        <div class="blog-recent-posts mt-3">
                            <h6 class="section-label">Recent Posts</h6>
                            <div class="mt-75">
                                @foreach($data as $blog)

                                <div class="d-flex mb-2">
                                    <a href="{{ url('blog-detail/'.$blog->id) }}" class="me-2">
                                        <img class="rounded" src="{{$blog->image}}" width="100" height="70" alt="Recent Post Pic" />
                                    </a>
                                    <div class="blog-info">
                                        <h6 class="blog-recent-post-title">
                                            <a href="{{ url('blog-detail/'.$blog->id) }}" class="text-body-heading">{{$blog->title}}</a>
                                        </h6>
                                        <div class="text-muted mb-0">Jan 14 2020</div>
                                    </div>
                                </div>

                                @endforeach


                            </div>
                        </div>
                        <!--/ Recent Posts -->

                        <!-- Categories -->
                        {{-- <div class="blog-categories mt-3">
                         <h6 class="section-label">Categories</h6>
                         <div class="mt-1">
                             <div class="d-flex justify-content-start align-items-center mb-75">
                                 <a href="#" class="me-75">
                                     <div class="avatar bg-light-primary rounded">
                                         <div class="avatar-content">
                                             <i data-feather="watch" class="avatar-icon font-medium-1"></i>
                                         </div>
                                     </div>
                                 </a>
                                 <a href="#">
                                     <div class="blog-category-title text-body">Fashion</div>
                                 </a>
                             </div>
                             <div class="d-flex justify-content-start align-items-center mb-75">
                                 <a href="#" class="me-75">
                                     <div class="avatar bg-light-success rounded">
                                         <div class="avatar-content">
                                             <i data-feather="shopping-cart" class="avatar-icon font-medium-1"></i>
                                         </div>
                                     </div>
                                 </a>
                                 <a href="#">
                                     <div class="blog-category-title text-body">Food</div>
                                 </a>
                             </div>
                             <div class="d-flex justify-content-start align-items-center mb-75">
                                 <a href="#" class="me-75">
                                     <div class="avatar bg-light-danger rounded">
                                         <div class="avatar-content">
                                             <i data-feather="command" class="avatar-icon font-medium-1"></i>
                                         </div>
                                     </div>
                                 </a>
                                 <a href="#">
                                     <div class="blog-category-title text-body">Gaming</div>
                                 </a>
                             </div>
                             <div class="d-flex justify-content-start align-items-center mb-75">
                                 <a href="#" class="me-75">
                                     <div class="avatar bg-light-info rounded">
                                         <div class="avatar-content">
                                             <i data-feather="hash" class="avatar-icon font-medium-1"></i>
                                         </div>
                                     </div>
                                 </a>
                                 <a href="#">
                                     <div class="blog-category-title text-body">Quote</div>
                                 </a>
                             </div>
                             <div class="d-flex justify-content-start align-items-center">
                                 <a href="#" class="me-75">
                                     <div class="avatar bg-light-warning rounded">
                                         <div class="avatar-content">
                                             <i data-feather="video" class="avatar-icon font-medium-1"></i>
                                         </div>
                                     </div>
                                 </a>
                                 <a href="#">
                                     <div class="blog-category-title text-body">Video</div>
                                 </a>
                             </div>
                         </div>
                     </div> --}}
                        <!--/ Categories -->
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- END: Content-->

    <!-- END: Content-->
    <!-- END: Main Menu-->

    <div class="row align-item-end">
        <div id="cometchat"></div>
    </div>

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- commetchat start -->


    <!-- BEGIN: Footer-->
    @include('client.dashboard.includes.footer')
    <!-- END: Footer-->
    <!-- commetchat end -->

    <!-- BEGIN: Vendor JS-->
    <script src="{{asset('app-assets/vendors/js/vendors.min.js')}}"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="{{asset('app-assets/vendors/js/charts/apexcharts.min.js')}}"></script>
    <script src="{{asset('app-assets/vendors/js/extensions/toastr.min.js')}}"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{asset('app-assets/js/core/app-menu.js')}}"></script>
    <script src="{{asset('app-assets/js/core/app.js')}}"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="{{asset('app-assets/js/scripts/pages/dashboard-ecommerce.js')}}"></script>
    <!-- END: Page JS-->

    <script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }
        })
    </script>
</body>
<!-- END: Body-->

</html>
