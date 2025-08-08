@extends('client.layouts.master')
@section('title')
Registration - {{ config('app.name') }}
@endsection
@section('content')

<section>
    <div class="block no-padding  gray">
        <div class="container">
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
                            <h3>Select Your Availability</h3>
                            <form action="{{ route('doctor.availability.store') }}" method="post">
                                @csrf
                                <div class="cfield">
                                    <input type="time" id="time" class="form-control" name="time" placeholder="Time" required />
                                </div>
                                <div class="cfield">
                                    <input type="date" id="date" class="form-control" name="date" required placeholder="Date" />
                                </div>
                                <button type="submit">Set Availability</button>
                            </form>
                        </div>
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