<!doctype html>
<html>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Form - {{ app_name() }}</title>
    <link href='#' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css' rel='stylesheet'>
    <script type='text/javascript' src='#'></script>
    <link rel="stylesheet" href="{{ asset('css/modal_style.css') }}">
    <script src='https://code.jquery.com/jquery-3.1.0.min.js'></script>
    <!-- <script type='text/javascript' src='{{ asset('js/question.js') }}'></script> -->

</head>

<body className='snippet-body' style="background-image: url('img/bg-questions.jpg');
background-position: center;
background-repeat: no-repeat;
background-size: cover;">
    <div class="container" style="background-image: url('img/bg-questions.jpg');">
        <div class="card">
            <div class="form">
                <div class="left-side">
                    <div class="left-heading">
                        <div class="res-logo"><img src="img/logo-with-text-dark.png" alt="" style="width: 160px" /></div>
                    </div>

                    <div class="steps-content">
                        <h3>Step <span class="step-number">1</span></h3>
                        <p class="step-number-content active">Choose you Support. </p>
                        <p class="step-number-content d-none">Get to know better by adding your diploma,certificate and
                            education life.</p>
                        <p class="step-number-content d-none">Help companies get to know you better by telling then
                            about your past experiences.</p>
                        <p class="step-number-content d-none">Add your profile piccture and let companies find youy
                            fast.</p>
                    </div>
                    <!-- <ul class="progress-bar">
                        <li class="active">Social Information</li>
                        <li>Color Scheme</li>
                    </ul> -->

                </div>

                <div class="right-side">
                    <form method="POST" action="{{ route('ques.catagory') }}">
                        {{ csrf_field() }}
                        <div class="main active">
                            {{-- <small><img src="{{ asset('img/logo-with-text-dark.png') }}"></small>--}}
                            <div class="text">
                                <h2>Choose you Support.</h2>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="hidden" name="uid" value="{{ session()->get('lastid') }}">
                                    <input type="radio" id="divorce" name="cat_a" value="1" />
                                    <span>Separation and Divorce </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" id="toxic" name="cat_a" value="2" />
                                    <span>Toxic Relationships </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" id="grief" name="cat_a" value="3" />
                                    <span>Grief </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" id="addiction" name="cat_a" value="4" />
                                    <span>Addiction </span>
                                </div>
                            </div>
                            <div class="buttons">
                                <button type="submit" class="next_button" id="submit_button">Next Step</button>
                            </div>
                        </div>
                    </form>

                    <!-- <div class="main">
                            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />
                                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                            </svg>

                            <div class="text congrats">
                                <h2>Congratulations!</h2>
                                <p>Thanks Mr./Mrs. <span class="shown_name"></span> your information have been submitted
                                    successfully for the future reference we will contact you soon.</p>
                            </div>
                        </div> -->
                </div>
            </div>
        </div>
    </div>
   

    <!-- <script type='text/javascript'>
            var next_click = document.querySelectorAll(".next_button");
            var main_form = document.querySelectorAll(".main");
            var step_list = document.querySelectorAll(".progress-bar li");
            var num = document.querySelector(".step-number");
            let formnumber = 0;

            next_click.forEach(function (next_click_form) {
                next_click_form.addEventListener('click', function () {
                    if (!validateform()) {
                        return false
                    }
                    formnumber++;
                    updateform();
                    progress_forward();
                    contentchange();
                });
            });

            var back_click = document.querySelectorAll(".back_button");
            back_click.forEach(function (back_click_form) {
                back_click_form.addEventListener('click', function () {
                    formnumber--;
                    updateform();
                    progress_backward();
                    contentchange();
                });
            });

            var username = document.querySelector("#user_name");
            var shownname = document.querySelector(".shown_name");


            var submit_click = document.querySelectorAll(".submit_button");
            submit_click.forEach(function (submit_click_form) {
                submit_click_form.addEventListener('click', function () {
                    shownname.innerHTML = username.value;
                    formnumber++;
                    updateform();
                });
            });

            var heart = document.querySelector(".fa-heart");
            heart.addEventListener('click', function () {
                heart.classList.toggle('heart');
            });


            var share = document.querySelector(".fa-share-alt");
            share.addEventListener('click', function () {
                share.classList.toggle('share');
            });



            function updateform() {
                main_form.forEach(function (mainform_number) {
                    mainform_number.classList.remove('active');
                })
                main_form[formnumber].classList.add('active');
            }

            function progress_forward() {
                // step_list.forEach(list => {

                //     list.classList.remove('active');

                // });


                num.innerHTML = formnumber + 1;
                step_list[formnumber].classList.add('active');
            }

            function progress_backward() {
                var form_num = formnumber + 1;
                step_list[form_num].classList.remove('active');
                num.innerHTML = form_num;
            }

            var step_num_content = document.querySelectorAll(".step-number-content");

            function contentchange() {
                step_num_content.forEach(function (content) {
                    content.classList.remove('active');
                    content.classList.add('d-none');
                });
                step_num_content[formnumber].classList.add('active');
            }


            function validateform() {
                validate = true;
                var validate_inputs = document.querySelectorAll(".main.active input");
                validate_inputs.forEach(function (vaildate_input) {
                    vaildate_input.classList.remove('warning');
                    if (vaildate_input.hasAttribute('require')) {
                        if (vaildate_input.value.length == 0) {
                            validate = false;
                            vaildate_input.classList.add('warning');
                        }
                    }
                });
                return validate;
            }
        </script> -->
    <!-- <script type='text/javascript'>
            var myLink = document.querySelector('a[href="#"]');
            myLink.addEventListener('click', function (e) {
                e.preventDefault();
            });
        </script> -->
</body>

</html>