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

        /* MEDIA QUERIES */
        /* FOR iPHONE SE */
        /* @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) {
            
        } */
        /* For mobile phones: */
        [class*="col-"] {
            width: 100%;
        }

        @media only screen and (min-width: 280px) {

            /* For tablets: */
            .col-s-1 {
                width: 8.33%;
            }

            .col-s-2 {
                width: 16.66%;
            }

            .col-s-3 {
                width: 25%;
            }

            .col-s-4 {
                width: 33.33%;
            }

            .col-s-5 {
                width: 41.66%;
            }

            .col-s-6 {
                width: 50%;
            }

            .col-s-7 {
                width: 58.33%;
            }

            .col-s-8 {
                width: 66.66%;
            }

            .col-s-9 {
                width: 75%;
            }

            .col-s-10 {
                width: 83.33%;
            }

            .col-s-11 {
                width: 91.66%;
            }

            .col-s-12 {
                width: 100%;
            }
        }

        @media only screen and (min-width: 768px) {

            /* For desktop: */
            .col-1 {
                width: 8.33%;
            }

            .col-2 {
                width: 16.66%;
            }

            .col-3 {
                width: 25%;
            }

            .col-4 {
                width: 33.33%;
            }

            .col-5 {
                width: 41.66%;
            }

            .col-6 {
                width: 50%;
            }

            .col-7 {
                width: 58.33%;
            }

            .col-8 {
                width: 66.66%;
            }

            .col-9 {
                width: 75%;
            }

            .col-10 {
                width: 83.33%;
            }

            .col-11 {
                width: 91.66%;
            }

            .col-12 {
                width: 100%;
            }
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
                            <h2 class="content-header-title float-start mb-0">Inbox</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Inbox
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
            <div class="col-xxl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="cometchat" class="cometchat"></div>
            </div>
        </div>
    </div>

    @php
    $uid=session()->get('lastid');
    $users = DB::table('users')->where('id',74)->first();
    $sid = $users->username;
    $uname = session()->get('uname');
    @endphp

    <!-- new -->

    <script>
        window.addEventListener('DOMContentLoaded', (event) => {
            CometChatWidget.init({
                "appID": "22714909a58435a7",
                "appRegion": "us",
                "authKey": "bd3e385fda3f45201d52c578693b6202d7736506"
            }).then(response => {
                // to create users
                const uid = '75';
                console.log(uid);
                const sid = "<?php echo $sid ?>";
                alert(sid);
                const uname = "<?php echo $uname ?>";
                alert(uname);
                const user = new CometChatWidget.CometChat.User(uid);
                user.setName(uname);
                //   exit;
                //   user.setAvatar("https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.imdb.com%2Fname%2Fnm2110418%2F&psig=AOvVaw3nswIMhQd9Ry_rNWnmsEBw&ust=1665569640517000&source=images&cd=vfe&ved=0CAwQjRxqFwoTCIivmsj41_oCFQAAAAAdAAAAABAE");
                //   user.setLink("PROFILE_LINK");
                CometChatWidget.createOrUpdateUser(user).then((user) => {



                    console.log("Initialization completed successfully");
                    //You can now call login function.
                    CometChatWidget.login({
                        // logged-in(sender-user).
                        "uid": uid
                    }).then(response => {
                        CometChatWidget.launch({
                            "widgetID": "6eafa978-eb7a-454f-b766-4a1def3d919e",
                            "docked": "false",
                            "target": "#cometchat",
                            "alignment": "right", //left or right
                            "roundedCorners": "true",
                            "height": "350px",
                            "width": "970px",
                            // reciever-user(end)
                            //default UID (user) or GUID (group) to show,
                            "defaultID": sid,
                            // "defaultID": , 
                            "defaultType": 'user' //user or group
                        });
                        // CometChatWidget.chatWithUser(sid);
                    }, error => {
                        console.log("User login failed with error:", error);
                        //Check the reason for error and take appropriate action.
                    });
                }, error => {
                    console.log("Initialization failed with error:", error);
                    //Check the reason for error and take appropriate action.
                });
            });
        });
    </script>
    <!-- <script>
	window.addEventListener('DOMContentLoaded', (event) => {
		CometChatWidget.init({
			"appID": "221724fcc8868574",
			"appRegion": "us",
			"authKey": "1bf4604b02590b3641184ca7992ef55f40ac1b5b"
		}).then(response => {
// to create users
const user = new CometChatWidget.CometChat.User("Rizwan112");
  user.setName("Rizwan112");
  user.setAvatar("https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.imdb.com%2Fname%2Fnm2110418%2F&psig=AOvVaw3nswIMhQd9Ry_rNWnmsEBw&ust=1665569640517000&source=images&cd=vfe&ved=0CAwQjRxqFwoTCIivmsj41_oCFQAAAAAdAAAAABAE");
//   user.setLink("PROFILE_LINK");
  CometChatWidget.createOrUpdateUser(user).then((user) => {



			console.log("Initialization completed successfully");
			//You can now call login function.
			CometChatWidget.login({
				"uid": "superhero1"
			}).then(response => {
				CometChatWidget.launch({
					"widgetID": "043ad9a8-9bdb-4268-a970-76ec6234a453",
					"docked": "true",
					"alignment": "left", //left or right
					"roundedCorners": "true",
					"height": "450px",
					"width": "400px",
					"defaultID": 'superhero1', //default UID (user) or GUID (group) to show,
					"defaultType": 'user' //user or group
				});
			}, error => {
				console.log("User login failed with error:", error);
				//Check the reason for error and take appropriate action.
			});
		}, error => {
			console.log("Initialization failed with error:", error);
			//Check the reason for error and take appropriate action.
		});
		});
	});
	</script> -->

    <script>
        // 	window.addEventListener('DOMContentLoaded', async (event) => {
        //         let authKey = "1bf4604b02590b3641184ca7992ef55f40ac1b5b";
        // var uid = "user1";
        // var name = "Kevin";

        // var user = new CometChat.User(uid);
        // console.log(user);
        // user.setName(name);

        // var us =await CometChat.createUser(user, authKey);
        // console.log(us);
        // .then(
        //     user => {
        // 		alert("user created");
        //         console.log("user created", user);
        //     }, error => {
        //         console.log("error", error);
        //     }
        // );
        // let limit = 30;
        // let usersRequest = new CometChat.UsersRequestBuilder()
        //                     .setLimit(limit)
        //                     .build();
        // 					console.log(usersRequest);
        // CometChatWidget.init({
        // 	"appID": "221724fcc8868574",
        // 	"appRegion": "us",
        // 	"authKey": "1bf4604b02590b3641184ca7992ef55f40ac1b5b"
        // }).then(response => {
        // 	console.log("Initialization completed successfully");
        // 	//You can now call login function.
        // 	CometChatWidget.login({
        // 		"uid": "superhero1"
        // 	}).then(response => {
        // 		CometChatWidget.launch({
        // 			"widgetID": "043ad9a8-9bdb-4268-a970-76ec6234a453",
        // 			"docked": "true",
        // 			"alignment": "left", //left or right
        // 			"roundedCorners": "true",
        // 			"height": "450px",
        // 			"width": "400px",
        // 			"defaultID": 'superhero1', //default UID (user) or GUID (group) to show,
        // 			"defaultType": 'user' //user or group
        // 		});
        // 	}, error => {
        // 		console.log("User login failed with error:", error);
        // 		//Check the reason for error and take appropriate action.
        // 	});
        // }, error => {
        // 	console.log("Initialization failed with error:", error);
        // 	//Check the reason for error and take appropriate action.
        // });
        // });
    </script>

    <!-- create user -->
    <script defer src="https://widget-js.cometchat.io/v3/cometchatwidget.js"></script>
    <footer class="footer footer-static footer-light">
        {{-- <p class="clearfix mb-0"><span class="float-md-start d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2021<a class="ms-25" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent</a><span class="d-none d-sm-inline-block">, All rights Reserved</span></span><span class="float-md-end d-none d-md-block">Hand-crafted & Made with<i data-feather="heart"></i></span></p> --}}
    </footer>
</body>

</html>