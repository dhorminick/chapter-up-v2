@extends('client.layouts.master')
@section('title')
    Login - {{ config('app.name') }}
@endsection

@section('content')

    <section>
        <div class="block no-padding  gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="inner2">
                            <div class="inner-title2">
                                <h3>Login</h3>
                                <span>Keep up to date with the latest news</span>
                            </div>
                            <div class="page-breacrumbs">
                                <ul class="breadcrumbs">
                                    <li><a href="{{ route('index.home') }}" title="">Home</a></li>
                                    <li><a href="{{ url('login') }}" title="">Login</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="block remove-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="account-popup-area signin-popup-box static">
                            <div class="account-popup">
                                {{-- <span>Lorem ipsum dolor sit amet consectetur adipiscing elit odio duis risus at lobortis ullamcorper</span> --}}
                                <form action="{{ route('client.login') }}" method="POST">
                                    @csrf
                                    @if(session()->has('error'))
                                    <div class="alert alert-danger">
                                        {{ session()->get('error') }}
                                    </div>
                                        @endif
                                    <div class="cfield">
                                        <input type="text" placeholder="Email" name="username" />
                                        <i class="la la-user pur-col"></i>
                                    </div>

                                    <div class="cfield">
                                        <input type="password" placeholder="********" name="password"/>
                                        <i class="la la-key pur-col"></i>
                                    </div>
                                    @if ($errors->has('error'))
                                        <span class="text-danger">{{ $errors->first('error') }}</span>
                                    @endif
                                    <p class="remember-label">
                                        <input type="checkbox" name="cb" id="cb1"><label for="cb1">Remember me</label>
                                    </p>
                                    <a href="#" title="">Forgot Password?</a>

                                    <button type="submit">Login</button>
                                </form>
                                <span class="text-center mt-2">Don't have an account yet?  <a href="{{route('client.register')}}" style="color: #8c52ff; font-weight: bold;" >Sign Up</a></span>
                                {{-- <div class="extra-login">
                                    <span>Or</span>
                                    <div class="login-social">
                                        <a class="fb-login" href="#" title=""><i class="fa-brands fa-facebook"></i></a>
                                        <a class="in-login" href="#" title=""><i class="fa-brands fa-instagram"></i></a>
                                        <a class="li-login" href="#" title=""><i class="fa-brands fa-linkedin"></i></a>
                                    </div>
                                </div> --}}
                            </div>
                        </div><!-- LOGIN POPUP -->
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
