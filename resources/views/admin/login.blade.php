@extends('layouts.app')
@section('title', 'Login Admin')
@section('content')
    <form class="card login-box" method="post" action="{{ route('admin.login.proses') }}">
        @csrf
        <h1 class="page" style="font-size:1.4rem">Login Admin</h1>
        <p class="sub">Khusus pengelola sistem.</p>
        <div class="field @error('username') has-err @enderror">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username"
                autofocus required>
            @error('username')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>
        <div class="field @error('password') has-err @enderror">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            @error('password')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>
        <button class="btn btn-brand" type="submit" style="width:100%;justify-content:center">Masuk</button>
    </form>
@endsection
