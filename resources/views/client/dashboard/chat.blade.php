<!DOCTYPE html>
<html class="loading semi-dark-layout" lang="en" data-layout="semi-dark-layout" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="description"
        content="Vuexy admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords"
        content="admin template, Vuexy admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- <title>@yield('tital')</title> -->
    <title>User</title>
    <link rel="apple-touch-icon" href="{{asset('img/chup.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('img/chup.png')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/brands.min.css"
        integrity="sha512-G/T7HQJXSeNV7mKMXeJKlYNJ0jrs8RsWzYG7rVACye+qrcUhEAYKYzaa+VFy6eFzM2+/JT1Q+eqBbZFSHmJQew=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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
    <link rel="stylesheet" type="text/css"
        href="{{asset('app-assets/css/plugins/extensions/ext-component-toastr.css')}}">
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
            left: 0;
            bottom: 0;
            width: 100%;
            text-align: center;
        }

        .scroll::-webkit-scrollbar {
            width: 12px;
            /* width of the entire scrollbar */
        }

        .scroll::-webkit-scrollbar-track {
            background: white;
            /* color of the tracking area */
        }

        .scroll::-webkit-scrollbar-thumb {
            background-color: #007bff;
            /* color of the scroll thumb */
            border-radius: 20px;
            /* roundness of the scroll thumb */
            border: 3px solid white;
            /* creates padding around scroll thumb */
        }

        .title {
            background: #6943AA;
            color: white;
            line-height: 2.5;
            border-radius: 8px 8px 0 0;
            text-align: center;
            font-size: 35px
        }

        .scroll {
            height: 500px;
            padding: 10px 30px 20px 30px;
            background: #FFFFFF;
            box-shadow: inset 0 32px 32px -32px rgb(0 0 0 /5%),
                inset 0 -32px 32px -32px rgb(0 0 0 /5%);
            overflow-y: scroll;
        }

        .scroll .chat {
            margin: 5px 0;
        }

        .scroll .chat p {
            word-wrap: break-word;
            padding: 8px 16px;
            box-shadow: 0 0 32px rgb(0 0 0 / 8%),
                0 16px 16px -16px rgb(0 0 0 / 10%);
        }

        .scroll .outgoing {
            display: flex;
        }

        .outgoing .text {
            max-width: calc(100% - 130px);
            margin-left: auto
        }

        .outgoing .text p {
            background: #333;
            color: #fff;
            border-radius: 18px 18px 0 18px;
        }

        .scroll .incoming {
            display: flex;
            align-items: center;
        }

        .incoming .text p {
            color: #333;
            background: #fff;
            border-radius: 18px 18px 0 18px;
        }

        .incoming .text {
            margin-left: 10px;
            max-width: calc(100% - 130px);
            margin-right: auto
        }

        .message {

            width: 70%;
            margin-bottom: 3px;


        }

        .messagee {
            width: 70%;
            margin-bottom: 3px;


        }

        .messagee .text {
            padding: 15px;
            background: #4A4B49;
            color: #F1F2EC;
            border-radius: 10px 10px 0px 10px;
            width: fit-content;
            margin-bottom: 3px;
        }

        .message .text {
            padding: 15px;
            background: #4A4B49;
            color: #F1F2EC;
            border-radius: 10px 10px 0px 10px;
            width: fit-content;
            margin-bottom: 3px;
        }

        .typing-area {
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
        }

        .typing-area .bom {
            background: #fff;
            height: 51px;
            width: 68px;
            text-align: center;
            border-radius: 23px;
        }
    </style>

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern navbar-floating footer-static " data-open="click"
    data-menu="vertical-menu-modern" data-col="">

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
        <div class="p-0 content-wrapper container-xxl">
            <div class="content-header row">
                <div class="mb-2 content-header-left col-md-9 col-12">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="mb-0 content-header-title float-start">Chat</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Dashboard</a>
                                    </li>

                                    <li class="breadcrumb-item active">Chat
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <div class="dropdown">
                            <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                                    data-feather="grid"></i></button>
                            <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="#"><i
                                        class="me-1" data-feather="check-square"></i><span
                                        class="align-middle">Todo</span></a><a class="dropdown-item" href="#"><i
                                        class="me-1" data-feather="message-square"></i><span
                                        class="align-middle">Chat</span></a><a class="dropdown-item" href="#"><i
                                        class="me-1" data-feather="mail"></i><span
                                        class="align-middle">Email</span></a><a class="dropdown-item" href="#"><i
                                        class="me-1" data-feather="calendar"></i><span
                                        class="align-middle">Calendar</span></a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <h1>Chat App</h1>

            </div>
            <div class="wrapper">

                <!-- <div class="content-detached content-left"> -->
                <div class="row">
                    <div class="col-4">
                        <div style="    height: 90px;
    width: 100%;
    background: black;
    margin-top: 52px;
    margin-left: 96px;
    border-radius: 8px;"></div>
                        <div class="sd" style="    background: gainsboro;
    height: 574px;
    margin-left: 96px;
    width: 100%;"></div>
                    </div>
                    <div class="col-xxl-8 col-lg-8 col-md-8 col-sm-8 col-8">
                        <div class="mx-5 mb-5">
                            <div id="login-prompt">
                                <input type="text" name="username" id="username" Placeholder="Enter Username">
                                <input type="submit" value="login" id="login" onclick="createUser()">
                            </div>
                            <div id="chat-window">
                                <p>Username : <span id="your-username">Pending...</span></p>
                                <!-- <a href="" id="logout" onclick="logout()">Logout</a> -->
                                <div class="title">Chat With Us</div>



                                <div id="messages" class="scroll">
                                    <div id="fetched"></div>
                                </div>
                                <form class="typing-area">

                                    <input type="text" name="message" id="message" class="rounded inputFeild"
                                        Placeholder="Enter Message">
                                    <div class="bom"><svg xmlns="http://www.w3.org/2000/svg" type="submit"
                                            id="sendmessage" width="30" value="Send" onclick="sendMessage()" height="30"
                                            fill="currentColor" class="mt-1 bi bi-send-fill" viewBox="0 0 16 16">
                                            <path
                                                d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083l6-15Zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471-.47 1.178Z" />
                                        </svg></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    </div>
    </div>











    @php
    $id = session()->get('lastid');
    $uid = session()->get('admin')->id;
    $users = DB::table('users')->where('id',74)->first();
    $sid = $users->username;
    $uname = session()->get('uname');

    $settingss = DB::table('settings')->where('id' , 1)->first();
    $auth_key = $settingss->comit_auth_key;
    $widget_id = $settingss->comit_app_widget_id;
    $app_id = $settingss->comit_app_id;

    $model = session()->get('model');
    $name = $model->username ;
    $id = $model->id;
    $group = $model->category_id
    @endphp





    <!-- create user -->
    <script defer src="https://widget-js.cometchat.io/v3/cometchatwidget.js"></script>
    <footer class="footer footer-static footer-light">
        {{-- <p class="clearfix mb-0"><span class="float-md-start d-block d-md-inline-block mt-25">COPYRIGHT &copy;
                2021<a class="ms-25" href="https://1.envato.market/pixinvent_portfolio"
                    target="_blank">Pixinvent</a><span class="d-none d-sm-inline-block">, All rights
                    Reserved</span></span><span class="float-md-end d-none d-md-block">Hand-crafted & Made with<i
                    data-feather="heart"></i></span></p> --}}
    </footer>

    <!-- BEGIN: Vendor JS-->
    <script src="../../../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Calendar's JS-->

    <!-- END: Calendar's JS-->

    <!-- BEGIN: Theme JS-->
    <script src="../../../app-assets/js/core/app-menu.min.js"></script>
    <script src="../../../app-assets/js/core/app.min.js"></script>
    <script src="../../../app-assets/js/scripts/customizer.min.js"></script>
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
		});
    </script>
    <script type="text/javascript" src="https://unpkg.com/@cometchat-pro/chat@3.0.10/CometChat.js"></script>
    <script>
        //   window.addEventListener('DOMContentLoaded', (event) => {

		let appID = "<?php echo $app_id ?>";
		let region = "us";
		let appSetting = new CometChat.AppSettingsBuilder()
			.subscribePresenceForAllUsers()
			.setRegion(region)
			.autoEstablishSocketConnection(true)
			.build();
		CometChat.init(appID, appSetting).then(
			() => {
				console.log("initialization Completed Successfully")
			}, error => {
				console.log("initialization Failed Successfully:", error)

			})

		let username = "<?php echo $name ?>";
		console.log(`username`, username)
		let authKey = "<?php echo $auth_key ?>"
		var UID = "<?php echo $id ?>";
		var name = username;
		var user = new CometChat.User(UID);
		user.setName(name);

		let Newuser = CometChat.createUser(user, authKey).then(
			user => {
				console.log("create user Successfully:", {
					user
				})
				UserloginIn(UID, authKey)

			},
			error => {
				console.log("error", error);
				if (error.code == "ERR_UID_ALREADY_EXISTS") {
					UserloginIn(UID, authKey)
				}
			})


		function UserloginIn(UID, authKey) {

			CometChat.login(UID, authKey).then(
				user => {
					console.log("Login Successfully:", {
						user
					})
					GroupJoin();
				},
				error => {
					console.log("Login Failed Successfully:", {
						error
					})

				})
		}

		function fetchMessage() {
			let messageRequest = new CometChat.MessagesRequestBuilder()
				.setLimit(50)
				.setGUID("<?php echo $group ?>")
				.setMessageId("1")
				.build();
			messageRequest.fetchNext().then(
				messages => {
					console.log("message index", messages)
					for (var i = 0; i <= messages.length; i++) {
						if (messages[i].category == "message" && "<?php echo $name ?>" == messages[i].sender.name) {
							document.getElementById('fetched').innerHTML += `<div class="chat outgoing"> <div class="text"><p> ${messages[i].text}</p></div></div>`;
						} else if (messages[i].category == "action") {
							document.getElementById('fetched').innerHTML += `<div class="chat outgoing"> <div class="text"><p> ${messages[i].message}</p></div></div>`;
						} else if (messages[i].category == "message" && "<?php echo $name ?>" != messages[i].sender.name) {
							document.getElementById('fetched').innerHTML += `<div class="chat incoming"> <div class="text"><p> ${messages[i].text}</p></div></div>`;
						}

					}
				}
			)
		}



		function GroupJoin() {

			document.getElementById('login-prompt').style.display = "none"
			document.getElementById('chat-window').style.display = "block"

			document.getElementById('your-username').innerHTML = user.name;
			createMsgListener()

			var GUID = "<?php echo $group ?>";
			var password = "";
			var groupType = CometChat.GROUP_TYPE.PRIVATE;
			CometChat.joinGroup(GUID, groupType, password).then(
				group => {
					console.log("Group join Successfully:", group)


				}, error => {
					console.log("Group join Failed with exception:", error)
						fetchMessage();

				}
			)
		}







		function createMsgListener() {
			let listenerID = "GLOBAL_LISTENER_ID";

			CometChat.addMessageListener(
				listenerID,
				new CometChat.MessageListener({
					onTextMessageReceived: textMessage => {

						document.getElementById('messages').innerHTML += `<div class="chat incoming"> <div class="text"><p>${textMessage.sender.name}:<br> ${textMessage.text}</p></div></div>`;
						console.log("text message recived Successfully", textMessage);
					},
					onMediaMessageReceived: testMessage => {
						console.log("media message recived Successfully", mediaMessage);
					},
					onCustomMessageReceived: testMessage => {
						console.log("Custom message recived Successfully", customMessage);
					},
				})
			)
		}

		function removeMsgListener() {
			let listenerID = "GLOBAL_LISTENER_ID";

			CometChat.removeMessageListener(
				listenerID,

			);
		}

		function sendMessage(msg) {
			let receiverID = "<?php echo $group ?>";
			let messageText = document.getElementById('message').value;
			let receiverType = CometChat.RECEIVER_TYPE.GROUP;
			let textMessage = new CometChat.TextMessage(receiverID, messageText, receiverType);

			CometChat.sendMessage(textMessage).then(
				message => {
					console.log("Message send Successfully:", message);
					document.getElementById('messages').innerHTML += `<div class="chat outgoing"> <div class="text"><p> ${message.text}</p></div></div>`;
					CometChat.CometChatHelper.getConversationFromMessage(message).then(
						coversation =>{
							console.log("Conversation",coversation);
						}
					)

				}, error => {
					console.log("Message sending failed with error:", error);
				}
			);



		}

		const btn = document.getElementById('sendmessage');

		btn.addEventListener('click', function handleClick(event) {
			// 👇️ if you are submitting a form (prevents page reload)
			event.preventDefault();

			const firstNameInput = document.getElementById('message');

			// Send value to server
			console.log(firstNameInput.value);

			// 👇️ clear input field
			firstNameInput.value = '';
		});


        function call(){
			var receiverID = "UID";
var callType = CometChat.CALL_TYPE.VIDEO;
var receiverType = CometChat.RECEIVER_TYPE.USER;

var call = new CometChat.Call(receiverID, callType, receiverType);

CometChat.initiateCall(call).then(
  outGoingCall => {
    console.log("Call initiated successfully:", outGoingCall);
  }, error => {
    console.log("Call initialization failed with exception:", error);
  }
);
		}


    </script>
</body>


</html>