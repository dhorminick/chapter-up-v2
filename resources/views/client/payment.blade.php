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
        border: 1px solid #8c52ff;
    }

    .nav-pills .nav-link {
        color: #555;
        margin-top: 10px;
    }

    .nav-pills .nav-link.active {
        color: white;
        background-color: #8c52ff;
        border-radius: 30px
    }

    input[type="radio"] {
        margin-right: 5px
    }

    .bold {
        font-weight: bold
    }



    .btnn {
        color: white;
        background-color: #8c52ff;
        border-radius: 30px;

    }
</style>

<section>
    <div class="block no-padding  gray">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner2">
                        <div class="inner-title2">
                            <h3>Payment</h3>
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
            <div class="col-lg-6 mx-auto">
                <div class="card" style="border:none">
                    <div class="card-header round" style="background: #fff5d5; border-radius: 30px; padding:40px">
                        <div class="row mb-4">
                            <div class="col-8 text-left">
                                <h3 class="display-6">Start your free trial</h3>
                                <p>Join today and get your first meeting free!
                                    No commitment, cancel anytime
                                </p>
                            </div>
                        </div> <!-- End -->
                        <div class="bg-white shadow-sm round pt-5 mb-4 pl-2 pr-2 pb-2">
                            <!-- Credit card form tabs -->
                            <div class="col-8 text-left">
                                <h6 class="display-6">First meeting free</h6>
                                <p>Special summer offer</p><br>
                                <p class="text-primary">Get 90% off your first month</p>
                            </div>

                        </div> <!-- End -->
                        <div class="row mb-2">
                            <div class="col-md-12 text-left">
                                <h3 class="display-6">Payment details</h3>
                            </div>
                        </div>

                        <!-- new card for form start here -->

                        <div class="row">
                            <div class="col-12 mx-auto">
                                <div class="card ">
                                    <div class="card-header">
                                        <div class="bg-white shadow-sm pt-4 pl-2 pr-2 pb-2">
                                            <!-- Credit card form tabs -->
                                            <ul role="tablist" class="nav bg-light nav-pills rounded nav-fill mb-3">
                                                <li class="nav-item"> <a data-toggle="pill" href="#credit-card" class="nav-link active "> <i class="fas fa-credit-card mr-2"></i> Credit Card </a> </li>
                                                <li class="nav-item"> <a data-toggle="pill" href="#paypal" class="nav-link "> <i class="fab fa-paypal mr-2"></i> Paypal </a> </li>

                                            </ul>
                                        </div> <!-- End -->
                                        <!-- Credit card form content -->
                                        <div class="tab-content">
                                            <!-- credit card info-->
                                            <div id="credit-card" class="tab-pane fade show active pt-3">
                                                <form method="POST" action="{{ route('client.payment') }}">
                                                    {{ csrf_field() }}

                                                    <div class="form-group">

                                                        <div class="input-group"> <input type="text" name="cardNumber" placeholder="Valid card number" class="form-control " maxlength="16" size="16" onkeypress="return checkDigit(event)" onkeyup="validateCard(this.value)" id="invalid" required>
                                                            <div class="input-group-append"> <span class="input-group-text text-muted"> <i id="visa" class="fab fa-cc-visa mx-1"></i> <i id="master" class="fab fa-cc-mastercard mx-1"></i></span> </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-8">
                                                            <div class="form-group">
                                                                <div class="input-group"> <input type="text" name="expiryMonth" placeholder="MM" maxlength="2" size="2" onkeypress="return checkDigit(event)" onkeyup="checkMonth(this.value)" id="invalidm" class="form-control" required> <input type="text" name="expiryYear" placeholder="YY" maxlength="2" size="2" onkeypress="return checkDigit(event)" onkeyup="checkYear(this.value)" id="invalidy" class="form-control" required> </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="form-group mb-4"> <input type="text" name="cvv" placeholder="CVV" maxlength="3" size="3" onkeypress="return checkDigit(event)" required class="form-control"> </div>
                                                        </div>
                                                    </div>
                                                    <button type="submit" id="cbtn" class="subscribe btn btnn btn-block shadow-sm"> Confirm Payment </button>
                                                </form>

                                            </div> <!-- End -->
                                            <!-- Paypal info -->
                                            <div id="paypal" class="tab-pane fade pt-3">
                                                <form method="POST" action="{{ route('client.paypal') }}">
                                                    {{ csrf_field() }}

                                                    <div class="form-group">
                                                        <input type="hidden" name="amount" value="70">
                                                        <!-- <div class="input-group"> <input type="text" name="payEmail" placeholder="Enter you Email" class="form-control" required>
                                                            <div class="input-group-append">
                                                                 <span class="input-group-text text-muted"> <i class="fab fa-paypal mr-2"></i> 
                                                                 <i id="master" class="fab fa-cc-mastercard mx-1"></i> 
                                                                </span> 
                                                                </div>
                                                        </div> -->
                                                    </div>

                                                    <button type="submit" id="cbtn" class="subscribe btn btnn btn-block shadow-sm"> <i class="fab fa-paypal mr-2"></i> Pay with Paypal </button>
                                                </form>

                                                <!-- End -->
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <!-- new card for form end here -->


                            </div>
                        </div>
                    </div>
                </div>
            </div>
</section>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>
<script>
    if (validateCard(card) && checkMonth(month) && checkYear(year) == "valid") {
        console.log("validator");
        document.getElementById("cbtn").disabled = false;
    } else {
        alert("hello");
        document.getElementById("cbtn").disabled = true;
    }

    function checkDigit(event) {
        var code = (event.which) ? event.which : event.keyCode;

        if ((code < 48 || code > 57) && (code > 31)) {
            return false;
        }

        return true;
    }
    // function to validate credit card
    function validateCard(card) {
        card = card.split('');

        if (card.length < 16) {

            document.getElementById("master").style.color = "";
            document.getElementById("visa").style.color = "";
            document.getElementById("invalid").style.border = "2px solid red";
            console.log("invalid card");
        } else {
            // to check visa or master card
            if (card[0] == 4) {
                document.getElementById("master").style.color = "";
                document.getElementById("visa").style.color = "blue";

            } else if (card[0] == 5) {
                document.getElementById("visa").style.color = "";
                document.getElementById("master").style.color = "red";

            } else {
                console.log('unknown');
            }

            card = card.reverse();
            let odd = [];
            let even = [];
            card.forEach((item, index) => {
                if (index % 2 == 0) {
                    odd.push(item);
                } else {
                    even.push(item);
                }
                // console.log(index) 
            });

            var sumodd = 0;
            var sumeven = 0;

            for (let i = 0; i < odd.length; i++) {
                sumodd += parseInt(odd[i]);
            }
            for (let i = 0; i < even.length; i++) {
                let a = parseInt(even[i] * 2);
                if (a > 9) {
                    a = a.toString().split('');
                    a = parseInt(a[0]) + parseInt(a[1]);
                }
                sumeven += a;
            }
            var total = sumeven + sumodd;
            if (total % 10 == 0) {
                document.getElementById("invalid").style.border = "2px solid green";
                console.log("valid");
            } else {
                document.getElementById("invalid").style.border = "2px solid red";
                return "invalid";
            }
        }
    }

    function checkMonth(month) {
        if (month > 12) {
            document.getElementById("invalidm").style.border = "2px solid red";
            return "invalid";
        } else {
            document.getElementById("invalidm").style.border = "2px solid green";

        }
    }

    function checkYear(year) {
        var cyear = new Date().getFullYear();
        cyear = cyear.toString().split('');
        cyear = cyear[2] + cyear[3];
        if (year < cyear) {
            document.getElementById("invalidy").style.border = "2px solid red";
            return "invalid";
        } else {
            document.getElementById("invalidy").style.border = "2px solid green";
            console.log("valid");
        }
    }
</script>


@endsection