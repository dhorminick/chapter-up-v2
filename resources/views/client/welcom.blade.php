@extends('client.layouts.master')
@section('title')
    Registration - {{ config('app.name') }}
@endsection
@section('content')
    <style>
        body {
            background: #ffffff
        }

        #svg {
            width: 100px;
            height: 100px;
            margin-block: inherit;
            margin-left: 300px;
            color: green;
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
        <div class="container py-5">
            <!-- For demo purpose -->

            <div class="row">
                <div class="col-md-12 col-lg-8 mx-auto">
                    <div class="card" style="border:none">
                        <div class="card-header" style="background: #fff2cb; border-radius: 30px; padding:40px">

                            <div style="align-items: center" class="bg-white shadow-sm round pt-5 mb-4 pl-2 pr-2 pb-2">
                                <!-- Credit card form tabs -->
                                <div class="row ">
                                    <div class="col-12 mr-md-3">
                                <svg xmlns="http://www.w3.org/2000/svg" id="svg" width="100" height="100"
                                     fill="currentColor" class="bi bi-patch-check" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                          d="M10.354 6.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                                    <path
                                        d="m10.273 2.513-.921-.944.715-.698.622.637.89-.011a2.89 2.89 0 0 1 2.924 2.924l-.01.89.636.622a2.89 2.89 0 0 1 0 4.134l-.637.622.011.89a2.89 2.89 0 0 1-2.924 2.924l-.89-.01-.622.636a2.89 2.89 0 0 1-4.134 0l-.622-.637-.89.011a2.89 2.89 0 0 1-2.924-2.924l.01-.89-.636-.622a2.89 2.89 0 0 1 0-4.134l.637-.622-.011-.89a2.89 2.89 0 0 1 2.924-2.924l.89.01.622-.636a2.89 2.89 0 0 1 4.134 0l-.715.698a1.89 1.89 0 0 0-2.704 0l-.92.944-1.32-.016a1.89 1.89 0 0 0-1.911 1.912l.016 1.318-.944.921a1.89 1.89 0 0 0 0 2.704l.944.92-.016 1.32a1.89 1.89 0 0 0 1.912 1.911l1.318-.016.921.944a1.89 1.89 0 0 0 2.704 0l.92-.944 1.32.016a1.89 1.89 0 0 0 1.911-1.912l-.016-1.318.944-.921a1.89 1.89 0 0 0 0-2.704l-.944-.92.016-1.32a1.89 1.89 0 0 0-1.912-1.911l-1.318.016z"/>
                                </svg>
                                    </div>
                                </div>
                                <div style="text-align:center">
                                    <p>Congratulations your account has been registered successfully!</p>
                                </div>

                                <div class="row justify-content-center">
                                    <div class="col-sm-6 mb-2 mr-4 col-lg-5">
                                        <a href="{{ url('login') }}">
                                            <button class="btn btnn">Click to login</button>
                                        </a>
                                    </div>
                                </div>
                            </div>


                        </div> <!-- End -->


                    </div>
                </div>
            </div> <!-- End -->

        </div>
    </section>



@endsection
