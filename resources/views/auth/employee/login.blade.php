@extends('auth.base',[

])
@section('content')
<div class="kt-login__container">
    <div class="kt-login__logo">
        <a href="#">
            {{-- <img alt="Logo" src="{{asset('demo8/assets/media/demos/demo8/click-logo.webp')}}" width="85%" /> --}}
            <img alt="Logo" src="https://placehold.co/1772x469" width="85%" />
        </a>
    </div>
    <form method="POST" class="kt-form" action="{{ route('karyawan.login') }}">
        @csrf
        <div class="kt-login__signin">
            <div class="kt-login__head">
                <h3 class="kt-login__title">Login Sebagai kepala </h3>
            </div>
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Email" name="email" autocomplete="off">
            </div>
            <div class="input-group">
                <input class="form-control" type="password" placeholder="Password" name="password">
            </div>
            <div class="kt-login__actions">
                <button id="kt_login_signin_submit" class="btn btn-brand btn-pill kt-login__btn-primary">Login</button>
            </div>
        </div>
    </form>
</div>
@endsection