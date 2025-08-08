@extends('client.layouts.master')
@section('title')
    Change Password - {{ config('app.name') }}
@endsection
@section('content')

    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">

                    <div class="col-lg-12 offset-3 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <h3>Change Password</h3>
                                <div class="change-password">
                                    <form action="" method="" class="needs-validation" novalidate>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <span class="pf-title">Old Password</span>
                                                <div class="pf-field">
                                                    <input type="password" name="password"/>
                                                </div>
                                                <span class="pf-title">New Password</span>
                                                <div class="pf-field">
                                                    <input type="password" name="new_password"/>
                                                </div>
                                                <span class="pf-title">Confirm Password</span>
                                                <div class="pf-field">
                                                    <input type="password" name="confirm_password"/>
                                                </div>
                                                <button type="submit">Update</button>
                                            </div>
                                            <div class="col-lg-6">
                                                <i class="la la-key big-icon"></i>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
