<!DOCTYPE html>
<html class="loading semi-dark-layout" lang="en" data-layout="semi-dark-layout" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
  <meta name="description" content="chapterup">
  <meta name="keywords" content="chapterup">
  <meta name="author" content="PIXINVENT">
  <meta name="csrf-token" content="{{ csrf_token() }}" />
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

  <!-- BEGIN: Custom CSS-->
  <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
  <!-- END: Custom CSS-->

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="">

  <!-- Header  -->
  @include('client.dashboard.includes.header')
  <!-- /Header  -->

  <!-- Navbar -->
  @include('client.dashboard.includes.navbar')
  <!-- /Navbar  -->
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
                  <!-- <li class="breadcrumb-item"><a href="#">Pages</a>
                                 </li>
                                 <li class="breadcrumb-item"><a href="#">Blog</a>
                                 </li> -->
                  <li class="breadcrumb-item active">List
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
              <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="app-todo.html"><i class="me-1" data-feather="check-square"></i><span class="align-middle">Todo</span></a><a class="dropdown-item" href="app-chat.html"><i class="me-1" data-feather="message-square"></i><span class="align-middle">Chat</span></a><a class="dropdown-item" href="app-email.html"><i class="me-1" data-feather="mail"></i><span class="align-middle">Email</span></a><a class="dropdown-item" href="app-calendar.html"><i class="me-1" data-feather="calendar"></i><span class="align-middle">Calendar</span></a></div>
            </div>
          </div>
        </div>
      </div>
      <div class="content-detached content-left">
        <div class="content-body">
          <!-- Blog Detail -->
          <div class="blog-detail-wrapper">
            <div class="row">
              <!-- Blog -->
              <div class="col-12">
                <div class="card">
                  <img src="{{$data->image}}" class="img-fluid card-img-top" alt="Blog Detail Pic" />
                  <div class="card-body">
                    <h4 class="card-title">{{$data->title}}</h4>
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
                        <span class="badge rounded-pill badge-light-danger me-50">Gaming</span>
                      </a>
                      <a href="#">
                        <span class="badge rounded-pill badge-light-warning">Video</span>
                      </a>
                    </div>
                    <p class="card-text mb-2">
                      {!! $data->description !!}
                    </p>
                    <h4 class="mb-75">Unprecedented Challenge</h4>
                    <ul class="p-0 mb-2">
                      <li class="d-block">
                        <span class="me-25">-</span>
                        <span>Preliminary thinking systems</span>
                      </li>
                      <li class="d-block">
                        <span class="me-25">-</span>
                        <span>Bandwidth efficient</span>
                      </li>
                      <li class="d-block">
                        <span class="me-25">-</span>
                        <span>Green space</span>
                      </li>
                      <li class="d-block">
                        <span class="me-25">-</span>
                        <span>Social impact</span>
                      </li>
                      <li class="d-block">
                        <span class="me-25">-</span>
                        <span>Thought partnership</span>
                      </li>
                      <li class="d-block">
                        <span class="me-25">-</span>
                        <span>Fully ethical life</span>
                      </li>
                    </ul>
                    <div class="d-flex align-items-start">
                      <div class="avatar me-2">
                        <img src="../../../app-assets/images/portrait/small/avatar-s-6.jpg" width="60" height="60" alt="Avatar" />
                      </div>
                      <div class="author-info">
                        <h6 class="fw-bolder">Willie Clark</h6>
                        <p class="card-text mb-0">
                          Based in London, Uncode is a blog by Willie Clark. His posts explore modern design trends through photos
                          and quotes by influential creatives and web designer around the world.
                        </p>
                      </div>
                    </div>
                    <hr class="my-2" />
                    <div class="d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center me-1">
                          <a href="#" class="me-50">
                            <i data-feather="message-square" class="font-medium-5 text-body align-middle"></i>
                          </a>
                          <a href="#">
                            <div class="text-body align-middle">19.1K</div>
                          </a>
                        </div>
                        <div class="d-flex align-items-center">
                          <a href="#" class="me-50">
                            <i data-feather="bookmark" class="font-medium-5 text-body align-middle"></i>
                          </a>
                          <a href="#">
                            <div class="text-body align-middle">139</div>
                          </a>
                        </div>
                      </div>
                      <div class="dropdown blog-detail-share">
                        <i data-feather="share-2" class="font-medium-5 text-body cursor-pointer" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
                        <div class="dropdown-menu dropdown-menu-end">
                          <a href="#" class="dropdown-item py-50 px-1">
                            <i data-feather="github" class="font-medium-3"></i>
                          </a>
                          <a href="#" class="dropdown-item py-50 px-1">
                            <i data-feather="gitlab" class="font-medium-3"></i>
                          </a>
                          <a href="#" class="dropdown-item py-50 px-1">
                            <i data-feather="facebook" class="font-medium-3"></i>
                          </a>
                          <a href="#" class="dropdown-item py-50 px-1">
                            <i data-feather="twitter" class="font-medium-3"></i>
                          </a>
                          <a href="#" class="dropdown-item py-50 px-1">
                            <i data-feather="linkedin" class="font-medium-3"></i>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!--/ Blog -->

              <!-- Blog Comment -->
              <div class="col-12 mt-1" id="blogComment">
                <h6 class="section-label mt-25">Comment</h6>
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-start">
                      <div class="avatar me-75">
                        <img src="../../../app-assets/images/portrait/small/avatar-s-9.jpg" width="38" height="38" alt="Avatar" />
                      </div>
                      <div class="author-info">
                        <h6 class="fw-bolder mb-25">Chad Alexander</h6>
                        <p class="card-text">May 24, 2020</p>
                        <p class="card-text">
                          A variation on the question technique above, the multiple-choice question great way to engage your
                          reader.
                        </p>
                        <a href="#">
                          <div class="d-inline-flex align-items-center">
                            <i data-feather="corner-up-left" class="font-medium-3 me-50"></i>
                            <span>Reply</span>
                          </div>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!--/ Blog Comment -->

              <!-- Leave a Blog Comment -->
              <div class="col-12 mt-1">
                <h6 class="section-label mt-25">Leave a Comment</h6>
                <div class="card">
                  <div class="card-body">
                    <form action="javascript:void(0)" class="form">
                      <div class="row">
                        <div class="col-sm-6 col-12">
                          <div class="mb-2">
                            <input type="text" class="form-control" placeholder="Name" />
                          </div>
                        </div>
                        <div class="col-sm-6 col-12">
                          <div class="mb-2">
                            <input type="email" class="form-control" placeholder="Email" />
                          </div>
                        </div>
                        <div class="col-sm-6 col-12">
                          <div class="mb-2">
                            <input type="url" class="form-control" placeholder="Website" />
                          </div>
                        </div>
                        <div class="col-12">
                          <textarea class="form-control mb-2" rows="4" placeholder="Comment"></textarea>
                        </div>
                        <div class="col-12">
                          <div class="form-check mb-2">
                            <input type="checkbox" class="form-check-input" id="blogCheckbox" />
                            <label class="form-check-label" for="blogCheckbox">Save my name, email, and website in this browser for the next time I comment.</label>
                          </div>
                        </div>
                        <div class="col-12">
                          <button type="submit" class="btn btn-primary">Post Comment</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <!--/ Leave a Blog Comment -->
            </div>
          </div>
          <!--/ Blog Detail -->

        </div>
      </div>
      <div class="sidebar-detached sidebar-right">
        <div class="sidebar">
          <div class="blog-sidebar my-2 my-lg-0">
            <!-- Search bar -->


            <!-- Recent Posts -->
            <div class="blog-recent-posts mt-3">
              <h6 class="section-label">Recent Posts</h6>
              <div class="mt-75">
                @foreach($all as $blog)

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


          </div>

        </div>
      </div>
    </div>
  </div>
  <!-- END: Content-->





  <div class="sidenav-overlay"></div>
  <div class="drag-target"></div>

  <!-- BEGIN: Footer-->
  @include('client.dashboard.includes.footer')

  <!-- END: Footer-->


  <!-- BEGIN: Vendor JS-->
  <script src="{{asset('app-assets/vendors/js/vendors.min.js')}}"></script>
  <!-- BEGIN Vendor JS-->

  <!-- BEGIN: Page Vendor JS-->
  <!-- END: Page Vendor JS-->

  <!-- BEGIN: Theme JS-->
  <script src="{{asset('app-assets/js/core/app-menu.min.js')}}"></script>
  <script src="{{asset('app-assets/js/core/app.min.js')}}"></script>
  <script src="{{asset('app-assets/js/scripts/customizer.min.js')}}"></script>
  <!-- END: Theme JS-->

  <!-- BEGIN: Page JS-->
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