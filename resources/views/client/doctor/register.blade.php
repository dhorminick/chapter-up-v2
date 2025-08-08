@extends('client.layouts.master')
@section('title')
    Registration - {{ config('app.name') }}
@endsection
@section('content')

    <section>
        <div class="block no-padding  gray">
            <div class="container
                <div class="row">
                    <div class="col-lg-12">
                        <div class="inner2">
                            <div class="inner-title2">
                                <h3>Register As A Professional</h3>
                          </div>
                            <div class="page-breacrumbs">
                                <ul class="breadcrumbs">
                                    <li><a href="{{ route('index.home') }}" title="">Home</a></li>
                                    <li><a href="{{ route('client.register') }}" title="">Register</a></li>

                                </ul>
                            </div>
                        </div>

                    </div>
                    @error('email')
                    <div class="alert alert-success col-12" role="alert">
                        {{ $message }}
                      </div>
                    @enderror
                    @if(isset($cpwd))
                    <div class="alert alert-danger col-12" role="alert">
                        {{ $cpwd }}
                      </div>
                    @endif
                    @if(isset($success))
                    <div class="alert alert-danger col-12" role="alert">
                        {{ $success }}
                      </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="block remove-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="account-popup-area signup-popup-box static">
                            <div class="account-popup">
                                <h3>Sign Up</h3>
                                <form action="{{ route('doctor.store') }}" method="post" >
                                    @csrf

                                    <div class="cfield">
                                        <input type="text"  placeholder="Username" name="username" required/>
                                        <i class="la la-user pur-col"></i>
                                    </div>

                                    <div class="cfield">
                                        <input type="email" required  placeholder="Email" name="email"/>
                                        <i class="la la-envelope-o pur-col"></i>
                                    </div>

                                    <div class="cfield">
                                        <input type="text" required  placeholder="Phone Number" name="mobile" maxlength="11" size="11" onkeypress="return checkDigit(event)">
                                        <i class="la la-phone pur-col"></i>
                                    </div>

                                    <div class="cfield">
                                        <input type="text" required placeholder="City" name="city" />
                                        <i class="la la-building-o pur-col"></i>
                                    </div>

                                    <div class="cfield">
                                        <input type="password" required placeholder="********" name="password"/>
                                        <i class="la la-key pur-col"></i>
                                    </div>


                                    <div class="cfield">
                                        <input type="password" required placeholder="********" name="cpassword"/>
                                        <i class="la la-key pur-col"></i>
                                    </div>


                                    <button type="submit">Signup</button>
                                </form>
                                {{-- <div class="extra-login">
                                    <span>Or</span>
                                    <div class="login-social">
                                        <a class="fb-login" href="#" title=""><i class="fa-brands fa-facebook"></i></a>
                                        <a class="in-login" href="#" title=""><i class="fa-brands fa-instagram"></i></a>
                                        <a class="li-login" href="#" title=""><i class="fa-brands fa-linkedin"></i></a>
                                    </div>
                                </div> --}}
                            </div>
                        </div><!-- SIGNUP POPUP -->
                    </div>
                </div>
            </div>
        </div>
    </section>
<script>
    function checkDigit(event) {
        var code = (event.which) ? event.which : event.keyCode;

        if ((code < 48 || code > 57) && (code > 31)) {
            return false;
        }

        return true;
    }
    function checkString(event) {
        var code = (event.which) ? event.which : event.keyCode;

        if ((code < 48 || code > 57) && (code > 31)) {
            return true;
        }

        return false;
    }
</script>
@endsection

