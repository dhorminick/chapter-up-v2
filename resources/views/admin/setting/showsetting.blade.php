@extends('admin.layout.template')
@section('tital','Add Package')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Setting Form</h4>
               
            </div>
           
            <div class="card-body">
                <form class="form form-horizontal" method="POST" action="">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Stripe Published Key</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="stripe_pkey" value="{{$settingModel[0]->stripe_pkey}}" disabled  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Stripe Secret Key</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="stripe_skey" value="{{$settingModel[0]->stripe_skey}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Commet-Chat Auth Key</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="comit_auth_key" value="{{$settingModel[0]->comit_auth_key}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Commet-Chat App ID</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="comit_app_id" value="{{$settingModel[0]->comit_app_id}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Commet-Chat App WidgetID</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="comit_app_widget_id" value="{{$settingModel[0]->comit_app_widget_id}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Paypal Mode</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_mode" value="{{$settingModel[0]->paypal_mode}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Sandbox Client Id</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_sandbox_cid" value="{{$settingModel[0]->paypal_sandbox_cid}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Sandbox Secret Id</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_sandbox_sid" value="{{$settingModel[0]->paypal_sandbox_sid}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Live Client Id</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_live_cid" value="{{$settingModel[0]->paypal_live_cid}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Live Secret Id</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_live_sid" value="{{$settingModel[0]->paypal_live_sid}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Facebook Link</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="facebook" value="{{$settingModel[0]->facebook}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Instagram Link</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="instagram" value="{{$settingModel[0]->instagram}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">LinkedIn Link</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="linkedin" value="{{$settingModel[0]->linkedin}}" disabled placeholder=""  />
                                </div>
                            </div>
                        </div>
                     

                        <div class="col-sm-9 offset-sm-3">
                            <a href="{{ url('setting/edit') }}"><button type="button" class="btn btn-primary me-1">Edit</button></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
 
@endsection

