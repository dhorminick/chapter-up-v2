<div>
    @if(Session::has('success'))
<div class= "alert alert-success">{{session('success')}}</div>
@endif
@if (Session::has('error'))
<div class="alert alert-error">{{session('error')}}</div>
@endif

</div>
