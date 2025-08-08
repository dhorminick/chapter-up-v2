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
    <script type='text/javascript' src='{{ asset('js/question.js') }}'></script>

</head>

<body className='snippet-body'>
    <div class="container" style="background-image: url('img/bg-questions.jpg');">
        <div class="card">
            <div class="form">
                <div class="left-side">
                <div class="left-heading">
                        <div class="res-logo"><img src="img/logo-with-text-dark.png" alt="" style="width: 160px" /></div>
                    </div>
                    <div class="steps-content">
                        <h3>Step <span class="step-number">1</span></h3>
                        <p class="step-number-content active">What kind of Support do you seek? </p>
                        <p class="step-number-content d-none">Get to know better by adding your diploma,certificate and
                            education life.</p>
                        <p class="step-number-content d-none">Help companies get to know you better by telling then
                            about your past experiences.</p>
                        <p class="step-number-content d-none">Add your profile piccture and let companies find youy
                            fast.</p>
                    </div>
                    <ul class="progress-bar">
                        <li class="active">Lose</li>
                        <li>Age group</li>
                        <li>Looking to gain</li>
                    </ul>

                </div>
                <div class="right-side">
                    <form method="POST" action="{{ route('ques-store') }}">
                        {{ csrf_field() }}
                        <div class="main active">
                            <div class="text">
                                <h2>Addiction</h2>
                            </div>
                            {{-- <small><img src="{{ asset('img/logo-with-text-dark.png') }}"></small>--}}
                            <div class="text">
                                <h2 name="n">What kind of addiction are you looking to get help with?</h2>
                                <input type="hidden" name="n" value="What kind of addiction are you looking to get help with?">
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" id="user_name" name="n_1" value="Drinking" require>
                                    <span>Drinking </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="n_1" value="Drugs">
                                    <span>Drugs </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="n_1" value="Sex & Porn">
                                    <span>Sex & Porn </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="n_1" value="Gambling">
                                    <span>Gambling </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="n_1" value="Eating">
                                    <span>Eating </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="n_1" value="Other">
                                    <span>Other </span>
                                </div>
                            </div>
                            <div class="buttons">
                                <button type="button" class="next_button">Next Step</button>
                            </div>
                        </div>
                        <div class="main">
                            <div class="text">
                                <h2>Addiction</h2>
                            </div>
                            <!-- <small><i class="fa fa-smile-o"></i></small> -->
                            <div class="text">
                                <h3 name="o">When did this happen?</h3>
                                <input type="hidden" name="o" value="When did this happen?">
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="o_1" value="Less than 3 months" require> 
                                    <span>Less than 3 months </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="o_1" value="Less than 12 months">
                                    <span>Less than 12 months </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="o_1" value="More than 12 months">
                                    <span>More than 12 months </span>
                                </div>
                                <div class="input-div"></div>
                            </div>
                            <div class="text">
                                <h3 name="p">What's your age group?</h3>
                                <input type="hidden" name="p" value="What's your age group?">
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="p_1" value="20s" require>
                                    <span>20s </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="p_1" value="30s">
                                    <span>30s </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="p_1" value="40s">
                                    <span>40s </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="p_1" value="50s">
                                    <span>50s </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="p_1" value="60s">
                                    <span>60s </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="p_1" value="70s">
                                    <span>70s </span>
                                </div>
                            </div>
                            <div class="buttons button_space" style="margin-top: 30px">
                                <button type="button" class="back_button">Back</button>
                                <button type="button" class="next_button">Next Step</button>
                            </div>
                        </div>

                        <div class="main">
                            <div class="text">
                                <h2>Addiction</h2>
                            </div>
                            {{-- <small><i class="fa fa-smile-o"></i></small>--}}
                            <div class="text">
                                <h3 name="q">What are you looking to gain? </h3>
                                <input type="hidden" name="q" value="What are you looking to gain?">
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" id="user_name" name="q_1" value="The feeling I'm not alone" require style="margin-left: -13px" >
                                    <span>The feeling I'm not alone </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="q_1" value="Get support from others experiencing similar issues in life" style="margin-left: -13px" />
                                    <span>Get support from others experiencing similar issues in life </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="q_1" value="Resources and tools to cope and heal">
                                    <span>Resources and tools to cope and heal </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="q_1" value="Safe space to share">
                                    <span>Safe space to share </span>
                                </div>
                            </div>
                            <div class="input-text">
                                <div class="input-div">
                                    <input type="radio" name="q_1" value="Set goals for the future">
                                    <span>Set goals for the future </span>
                                </div>
                                <div class="input-div">
                                    <input type="radio" name="q_1" value="Understand my previous relationships better">
                                    <span>Understand my previous relationships better </span>
                                </div>
                            </div>
                            <div class="buttons button_space" style="margin-top: 30px">
                                <button type="button" class="back_button">Back</button>
                                <button type="button" class="next_button">Next Step</button>
                            </div>
                        </div>
                        <div class="main">
                            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />
                                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                            </svg>
                            <div style="text-align:center">
                                <p>Lets begin your next chapter.</p>
                            </div>
                            <div class="buttons button_space" style="margin-top: 30px; margin-left: 80px">
                                <button type="button" class="back_button">Back</button>
                                <button type="submit" class="next_button">Submit</button>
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


    <script type='text/javascript'>
        var next_click = document.querySelectorAll(".next_button");
        var main_form = document.querySelectorAll(".main");
        var step_list = document.querySelectorAll(".progress-bar li");
        var num = document.querySelector(".step-number");
        let formnumber = 0;

        next_click.forEach(function(next_click_form) {
            next_click_form.addEventListener('click', function() {
                if (!validateform()) {
                    alert("please select one option.")
                    return false
                }else{
                formnumber++;
                updateform();
                progress_forward();
                contentchange();
                }
            });
        });

        var back_click = document.querySelectorAll(".back_button");
        back_click.forEach(function(back_click_form) {
            back_click_form.addEventListener('click', function() {
                formnumber--;
                updateform();
                progress_backward();
                contentchange();
            });
        });

        var username = document.querySelector("#user_name");
        var shownname = document.querySelector(".shown_name");


        var submit_click = document.querySelectorAll(".submit_button");
        submit_click.forEach(function(submit_click_form) {
            submit_click_form.addEventListener('click', function() {
                shownname.innerHTML = username.value;
                formnumber++;
                updateform();
            });
        });

        var heart = document.querySelector(".fa-heart");
        heart.addEventListener('click', function() {
            heart.classList.toggle('heart');
        });


        var share = document.querySelector(".fa-share-alt");
        share.addEventListener('click', function() {
            share.classList.toggle('share');
        });


        function updateform() {
            main_form.forEach(function(mainform_number) {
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
            step_num_content.forEach(function(content) {
                content.classList.remove('active');
                content.classList.add('d-none');
            });
            step_num_content[formnumber].classList.add('active');
        }


        function validateform() {
            validate = true;
            var validate_inputs = document.querySelectorAll(".main.active input");
            validate_inputs.forEach(function(vaildate_input) {
                vaildate_input.classList.remove('warning');
                var val=$("input[type='radio'][name="+vaildate_input.name+"]:checked").val();
                if (vaildate_input.hasAttribute('require')) {
                    if (val == undefined) {
                        validate = false;
                        vaildate_input.classList.add('warning');
                    } 
                   
                }
            });
            return validate;

        }
    </script>
    <script type='text/javascript'>
        var myLink = document.querySelector('a[href="#"]');
        myLink.addEventListener('click', function(e) {
            e.preventDefault();
        });
    </script>
</body>

</html>