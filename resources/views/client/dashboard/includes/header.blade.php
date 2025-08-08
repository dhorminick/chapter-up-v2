 <!-- BEGIN: Header-->
 <nav class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow container-xxl">
     <div class="navbar-container d-flex content">
         <div class="bookmark-wrapper d-flex align-items-center">
             <ul class="nav navbar-nav d-xl-none">
                 <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon" data-feather="menu"></i></a></li>
             </ul>
             <ul class="nav navbar-nav bookmark-icons">
                 <li class="nav-item d-none d-lg-block"><a class="nav-link" href="#" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Email"><i class="ficon" data-feather="mail"></i></a></li>
                 <li class="nav-item d-none d-lg-block"><a class="nav-link" href="#" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Chat"><i class="ficon" data-feather="message-square"></i></a></li>
                 <li class="nav-item d-none d-lg-block"><a class="nav-link" href="#" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Calendar"><i class="ficon" data-feather="calendar"></i></a></li>
                 <li class="nav-item d-none d-lg-block"><a class="nav-link" href="#" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Todo"><i class="ficon" data-feather="check-square"></i></a></li>
             </ul>

         </div>
         <ul class="nav navbar-nav align-items-center ms-auto">
             <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-style"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-moon ficon">
                         <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                     </svg></a></li>
             <li class="nav-item dropdown dropdown-user"><a class="nav-link dropdown-toggle dropdown-user-link" id="dropdown-user" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                     <div class="user-nav d-sm-flex d-none"><span class="user-name fw-bolder">
                             @if(Session::has('admin'))
                             {{ Session::get('admin')->username }}
                             @endif
                         </span><span class="user-status"></span></div><span class="avatar">
                         <img class="round" src=" https://e7.pngegg.com/pngimages/84/165/png-clipart-united-states-avatar-organization-information-user-avatar-service-computer-wallpaper.png

                {{-- @if(Session::has('admin'))
                {{ Session::get('admin')->photo }}
                @endif --}}

                " alt="avatar" height="40" width="40"><span class="avatar-status-online"></span></span>
                 </a>
                 <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
                    <a class="dropdown-item" href="{{url('profile')}}">
                        <i class="me-50" data-feather="user"></i> Profile
                    </a>
                    <a class="dropdown-item" href="{{ route('dashboard.dashboardblog') }}">
                        <i class="me-50" data-feather="mail"></i> Blogs
                    </a>
                    <a class="dropdown-item" href="{{ route('client.user.packages') }}">
                        <i class="me-50" data-feather="check-square"></i>My Package
                    </a>
                    <a class="dropdown-item" href="{{ route('dashboard.chat') }}">
                        <i class="me-50" data-feather="message-square"></i> Chats
                    </a>
                    <a class="dropdown-item" href="{{ route('client.fullcalendar') }}">
                        <i class="me-50" data-feather="calendar"></i> Calendar
                    </a>
                     <div class="dropdown-divider"></div>
                     <a class="dropdown-item" href="{{url('password')}}"><i class="me-50" data-feather="settings"></i> Settings
                    </a>
                     <a class="dropdown-item" href="{{ route('index.price') }}">
                        <i class="me-50" data-feather="credit-card"></i> Pricing
                    </a>
                     <a class="dropdown-item" href="{{route('index.faq')}}"><i class="me-50" data-feather="help-circle">

                     </i> FAQ
                    </a>
                     <a class="dropdown-item" href="{{url('client/logout')}}">
                        <i class="me-50" data-feather="power"></i> Logout
                    </a>
                 </div>
             </li>
         </ul>
     </div>
 </nav>

 <ul class="main-search-list-defaultlist-other-list d-none">
     <li class="auto-suggestion justify-content-between"><a class="d-flex align-items-center justify-content-between w-100 py-50">
             <div class="d-flex justify-content-start"><span class="me-75" data-feather="alert-circle"></span><span>No results found.</span></div>
         </a></li>
 </ul>
 <!-- END: Header-->