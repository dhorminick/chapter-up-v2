<footer class="style2">
    <div class="block">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 column">
                    <div class="widget">
                        <div class="about_widget">
                            <div class="logo">
                                <a href="{{ route('index.home') }}" title=""><img src="img/logo-with-text-dark.png"
                                        alt="" style="width: 200px" /></a>
                            </div>
                        </div><!-- About Widget -->
                    </div>
                </div>
                <div class="col-lg-2 column">
                    <div class="widget">
                        <h3 class="footer-title">PAGES</h3>
                        <div class="link_widgets3 nolines">
                            <div class="row">
                                <div class="col-lg-12 tab-hover">
                                    <a href="{{ route('index.group') }}" title="">Group </a>
                                    <a href="{{ route('index.about') }}" title="">About us </a>
                                    {{-- <a href="#" title="">Booking </a>--}}
                                    <a href="{{ route('index.contact') }}" title="">Contact Us </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 column">
                    <div class="widget">
                        <h3 class="footer-title">HELP</h3>
                        <div class="link_widgets3 nolines">
                            <div class="row">
                                <div class="col-lg-12 tab-hover">
                                    <a href="{{ route('index.faq') }}" title="">FAQs </a>
                                    <a href="{{ route('index.terms') }}" title="">Terms & Conditions </a>
                                    <a href="{{ route('index.privacy') }}" title="">Privacy Policy </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @php
                $footer=DB::select('select * from settings');
                @endphp
                <div class="col-lg-3 column">
                    <div class="widget">
                        <h3 class="footer-title">SOCIAL MEDIA</h3>
                        <div class="link_widgets3 nolines">
                            <div class="row">
                                <div class="col-lg-12 tab-hover">
                                    <a href="{{$footer[0]->facebook ?? null }}" title="" target="_blank"><i
                                            class="fa-brands fa-facebook" style="color: #4267B2; font-size: 18px"></i>
                                        Facebook</a>
                                    <a href="{{$footer[0]->instagram  ?? null}}" title="" target="_blank"><i
                                            class="fa-brands fa-instagram" style="color:#833AB4; font-size: 18px"></i>
                                        Instagram</a>
                                    <a href="{{$footer[0]->linkedin ?? null}}" title="" target="_blank"><i
                                            class="fa-brands fa-linkedin" style="color:#0072b1; font-size: 18px"></i>
                                        Linkedin</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="bottom-line style3">--}}
        {{-- <div class="container">--}}
            {{-- <span>© 2018 Jobhunt All rights reserved. Design by Creative Layers</span>--}}
            {{-- <a href="#scrollup" class="back-top" title="">Back to top <i class="la la-long-arrow-up"></i></a>--}}
            {{-- </div>--}}
        {{-- </div>--}}
</footer>

</div>

<div class="account-popup-area signin-popup-box">
    <div class="account-popup">
        <span class="close-popup"><i class="la la-close"></i></span>
        <h3>User Login</h3>
        <span>Click To Login With Demo User</span>
        <div class="select-user">
            <span>Candidate</span>
            <span>Employer</span>
        </div>
        <form>
            <div class="cfield">
                <input type="text" placeholder="Username" />
                <i class="la la-user"></i>
            </div>
            <div class="cfield">
                <input type="password" placeholder="********" />
                <i class="la la-key"></i>
            </div>
            <p class="remember-label">
                <input type="checkbox" name="cb" id="cb1"><label for="cb1">Remember me</label>
            </p>
            <a href="#" title="">Forgot Password?</a>
            <button type="submit">Login</button>
        </form>
        <div class="extra-login">
            <span>Or</span>
            <div class="login-social">
                <a class="fb-login" href="#" title=""><i class="fa fa-facebook"></i></a>
                <a class="tw-login" href="#" title=""><i class="fa fa-twitter"></i></a>
            </div>
        </div>
    </div>
</div><!-- LOGIN POPUP -->

<div class="account-popup-area signup-popup-box">
    <div class="account-popup">
        <span class="close-popup"><i class="la la-close"></i></span>
        <h3>Sign Up</h3>
        <div class="select-user">
            <span>Candidate</span>
            <span>Employer</span>
        </div>
        <form>
            <div class="cfield">
                <input type="text" placeholder="Username" />
                <i class="la la-user"></i>
            </div>
            <div class="cfield">
                <input type="password" placeholder="********" />
                <i class="la la-key"></i>
            </div>
            <div class="cfield">
                <input type="text" placeholder="Email" />
                <i class="la la-envelope-o"></i>
            </div>
            <div class="cfield">
                <input type="text" placeholder="Phone Number" />
                <i class="la la-phone"></i>
            </div>
            <button type="submit">Signup</button>
        </form>
        <div class="extra-login">
            <span>Or</span>
            <div class="login-social">
                <a class="fb-login" href="#" title=""><i class="fa fa-facebook"></i></a>
                <a class="tw-login" href="#" title=""><i class="fa fa-twitter"></i></a>
            </div>
        </div>
    </div>
</div><!-- SIGNUP POPUP -->


<script src="{{asset('assets/js/jquery.min.js')}}" type="text/javascript"></script>
<script src="assets/js/modernizr.js" type="text/javascript"></script>
<script src="assets/js/script.js" type="text/javascript"></script>
<script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/js/wow.min.js" type="text/javascript"></script>
<script src="assets/js/slick.min.js" type="text/javascript"></script>
<script src="assets/js/parallax.js" type="text/javascript"></script>
<script src="assets/js/select-chosen.js" type="text/javascript"></script>
<script src="assets/js/counter.js" type="text/javascript"></script>
<script src="assets/js/mouse.js" type="text/javascript"></script>
<script src="assets/js/creditly.js" type="text/javascript"></script>
@yield('scripts')
</body>
<!-- Mirrored from creativelayers.net/themes/jobhunt-html/index7.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 03 Aug 2022 12:22:06 GMT -->

</html>