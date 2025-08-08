@php
$uid=session()->get('admin');
$uid=$uid->id;
@endphp
<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        CometChatWidget.init({
            // "appID": "221724fcc8868574",
            "appID": "22714909a58435a7",
            "appRegion": "us",
            "authKey": "bd3e385fda3f45201d52c578693b6202d7736506"
            // "authKey": "1bf4604b02590b3641184ca7992ef55f40ac1b5b"
        }).then(response => {
            console.log("Initialization completed successfully");
            //You can now call login function.
            const uid = "<?php echo $uid; ?>";
            // alert(uid);

            CometChatWidget.login({
                "uid": uid
            }).then(response => {
                CometChatWidget.launch({
                    // "widgetID": "043ad9a8-9bdb-4268-a970-76ec6234a453",
                    "widgetID": "6eafa978-eb7a-454f-b766-4a1def3d919e",
                    "target": "#cometchat",
                    "docked": "true",
                    "alignment": "right", //left or right
                    "roundedCorners": "true",
                    "height": "450px",
                    "width": "400px",
                    //default UID (user) or GUID (group) to show,
                    // "defaultID": '57',
                    // "defaultID": 'superhero1',
                    "defaultID": 'uid',
                    "defaultType": 'user' //user or group
                }).then(response => {

                    // OPTIONAL: This is called in the success callback of launch method
                    CometChatWidget.on("onMessageReceived", (message) => {
                        console.log("CometChatWidget onMessageReceived", message);
                    });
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
</script>



<footer class="footer footer-static footer-light">
    {{-- <p class="clearfix mb-0"><span class="float-md-start d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2021<a class="ms-25" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent</a><span class="d-none d-sm-inline-block">, All rights Reserved</span></span><span class="float-md-end d-none d-md-block">Hand-crafted & Made with<i data-feather="heart"></i></span></p> --}}
</footer>
<button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>
<script defer src="https://widget-js.cometchat.io/v3/cometchatwidget.js"></script>
<!-- <script defer src="{{asset('app-assets/js/cometchat.js')}}"></script> -->
</body>

</html>