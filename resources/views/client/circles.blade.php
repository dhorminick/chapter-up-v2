@extends('client.layouts.master')
@section('title')
Registration - {{ config('app.name') }}
@endsection
@section('content')
<style>
    body {
        background: #ffffff
    }

    .round {
        border-radius: 30px;
    border-color: 1px #221ca5;

    }

    .nav-pills .nav-link {
        color: #555
    }

    .nav-pills .nav-link.active {
        color: white;
        background-color: #555;
        border-radius: 30px
    }

    input[type="radio"] {
        margin-right: 5px
    }

    .bold {
        font-weight: bold
    }
    #paybtn{
        display: block;
    min-height: 30px;
    padding: -2px;
    position: relative;
    padding: 0 12px;
    height: 32px;
    line-height: 30px;
    background: #1275ff;
    width: 135px;
    background-image: linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
    font-size: 14px;
    color: #fff;
    font-weight: bold;
    font-family: "Helvetica Neue",Helvetica,Arial,sans-serif;
    }
    .img{
        height: 130px;
        width: 150px;
    border-radius: 59px;
    }
    .line{
        background: #b75ecd;
    height: 0px;
    }
    .btnn {

    width: 220px;
    background: #817cef;
    border-color: #221ca5;
    border-radius: 31px;
    height: 50px;

    }
</style>

<section>
    <div class="block no-padding  gray">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner2">
                        <div class="inner-title2">
                            <h3>Circle</h3>



                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container py-5">
        <!-- For demo purpose -->

        <div class="row">
            <div class="col-md-12 col-lg-8 mx-auto">
                <div class="card" style="border:none">
                    <div class="card-header" style="background: #fff2cb; border-radius: 30px; padding:40px">
                        <div class="row mb-4">
                            <div class="col-12 text-left">
                                <h4 class="display-6"><b>You've been matched with these Circles:</b></h4>
                            </div>
                        </div> <!-- End -->
                        <div class="bg-white shadow-sm round pt-5 mb-4 pl-2 pr-2 pb-2">
                            <!-- Credit card form tabs -->
                            <div class="text-center ">
                                <h4 class="display-6"><b>{{$doctors->doctorname->title}}</b></h4>
                                <h5>{{$doctors->time}} US EST {{$doctors->day}}</h5><br>
                                <div class="row">
                                    <div class="col-md-3 offset-1"></div>
                                    <div class="col-md-4"><img src="{{$doctors->photo}}" alt="" class="img" /></div>
                                    <div class="col-md-3"></div>
                                </div><br>
                                <h6><b>Facilitated by {{$doctors->name}}</b></h6>
                                <a href="#"><u style="color:#817cef;"><h6><b>Read bio</b></h6></u></a><br>
                                <div class="row justify-content-center  mx-auto">
                                    <div class="col-sm-4 mr-3  col-md-6 col-lg-5 mb-2   ">
                                    <a href="{{ url('complete') }}"><button class="btn btnn "> Join Circle</button></a>
                                    </div>
                                </div>
                            </div>

                        </div> <!-- End -->





                    </div>
                </div>
            </div> <!-- End -->

        </div>
    </div>
    </div>
    </div>
</section>
@php
$uid=session()->get('lastid');
$uname=session()->get('uname');
@endphp

<!-- <script src="https://widget-js.cometchat.io/v2/resources/chat_bubble.svg"></script> -->
<script defer src="https://widget-js.cometchat.io/v3/cometchatwidget.js"></script>
<script>
	window.addEventListener('DOMContentLoaded', (event) => {
		CometChatWidget.init({
			"appID": "22714909a58435a7",
			"appRegion": "us",
			"authKey": "bd3e385fda3f45201d52c578693b6202d7736506"
		}).then(response => {
// to create users
const uid = "<?php echo $uid; ?>";
const uname = "<?php echo $uname; ?>";
const user = new CometChatWidget.CometChat.User(uid);
  user.setName(uname);
//   user.setAvatar("avatar_link");
//   user.setLink("PROFILE_LINK");
  CometChatWidget.createOrUpdateUser(user).then((user) => {



			console.log("user created successfully");

		});
	});
	});
	</script>


@endsection
