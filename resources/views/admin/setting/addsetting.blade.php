@extends('admin.layout.template')
@section('tital','Add Package')
@section('contant')
<div class="container">

    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Setting Form</h4>
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('setting')}}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Back
                        </a>
                    </div>
            </div>
            </div>
            <div class="col-4 mt-2 ">
                @if(session()->has('message'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
@endif
             </div>
            <div class="card-body">
                <form class="form form-horizontal" method="POST" action="{{route('setting.update', ['settingModel' => $settingModel[0]->id])}}">
                    @csrf
                    {{ method_field('PUT') }}
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Stripe Published Key</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="stripe_pkey" value="{{$settingModel[0]->stripe_pkey}}"   placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Stripe Secret Key</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="stripe_skey" value="{{$settingModel[0]->stripe_skey}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Commet-Chat Auth Key</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="comit_auth_key" value="{{$settingModel[0]->comit_auth_key}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Commet-Chat App ID</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="comit_app_id" value="{{$settingModel[0]->comit_app_id}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Commet-Chat App WidgetID</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="comit_app_widget_id" value="{{$settingModel[0]->comit_app_widget_id}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Paypal Mode</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_mode" value="{{$settingModel[0]->paypal_mode}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Sandbox Client Id</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_sandbox_cid" value="{{$settingModel[0]->paypal_sandbox_cid}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Sandbox Secret Id</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_sandbox_sid" value="{{$settingModel[0]->paypal_sandbox_sid}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Live Client Id</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_live_cid" value="{{$settingModel[0]->paypal_live_cid}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Live Secret Id</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="paypal_live_sid" value="{{$settingModel[0]->paypal_live_sid}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Facebook Link</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="facebook" value="{{$settingModel[0]->facebook}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">Instagram Link</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="instagram" value="{{$settingModel[0]->instagram}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3">
                                    <label class="col-form-label" for="title">LinkedIn Link</label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" id="title" class="form-control" name="linkedin" value="{{$settingModel[0]->linkedin}}"  placeholder=""  />
                                </div>
                            </div>
                        </div>
                     

                        <div class="col-sm-9 offset-sm-3">
                           <button type="text" class="btn btn-primary me-1">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- <script>
        CKEDITOR.replace( 'description' );
    </script> --}}
@endsection

