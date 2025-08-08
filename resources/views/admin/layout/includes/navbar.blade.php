 <!-- BEGIN: Main Menu-->
 <!-- BEGIN: Main Menu-->
 <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item me-auto" ><a class="navbar-brand"  href="{{url('admin')}}"><span class="brand-logo">
            </span>
            <div class="res-logo" >
                <img src="{{asset('app-assets\images\logo\chapp.png')}}" style="width: 130px;height: 40px; margin-top: 0; margin-left: 6px" alt="logo">
            </div>
                    {{-- <h2 class="brand-text">Admin</h2> --}}
                </a></li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse"><i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i><i class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc" data-ticon="disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('admin')}}"><i data-feather="home"></i><span class="menu-title text-truncate" data-i18n="Dashboards">Dashboards</span></a>

            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('candidate')}}"><i data-feather="user"></i><span class="menu-title text-truncate" data-i18n="User">User</span></a>

            </li>

            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('meetings')}}"><i data-feather="calendar"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Meetings</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('meetingdetail')}}"><i data-feather="calendar"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Meetings Details</span></a>
            </li>
             <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('package')}}"><i data-feather="package"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Package</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('feature')}}"><i data-feather="list"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Features</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('allgroup')}}"><i data-feather="users"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Groups</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('members')}}"><i data-feather="users"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Member Groups</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('doctor')}}"><i data-feather="user"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Doctors</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('blogs')}}"><i data-feather="file-text"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">blogs</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('setting')}}"><i data-feather="settings"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Setting</span></a>
            </li>
            {{-- <li class=" nav-item"><a class="d-flex align-items-center" href="{{url('admin/adddoctor')}}"><i data-feather="user-check"></i><span class="menu-title text-truncate" data-i18n="psychiatrist">Add Psychiatrist</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" href="app-email.html"><i data-feather="mail"></i><span class="menu-title text-truncate" data-i18n="Email">Email</span></a>
            </li>
            <li class=" nav-item"><a class="d-flex align-items-center" ><i data-feather="home"></i><span class="menu-title text-truncate" data-i18n="Dashboards">Dashboards</span></a>
                <ul class="menu-content">
                    <li><a class="d-flex align-items-center" href="dashboard-analytics.html"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Analytics">Analytics</span></a>
                    </li>
                    <li><a class="d-flex align-items-center" href="dashboard-ecommerce.html"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="eCommerce">eCommerce</span></a>
                    </li>
                </ul>
            </li> --}}
        </ul>
    </div>
</div>
<script>
    feather.replace()
  </script>
<!-- END: Main Menu-->
{{-- href="{{url('admin/adddoctor')}} --}}
