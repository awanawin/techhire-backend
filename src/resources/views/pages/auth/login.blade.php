@extends('layouts.portal')
@section('title','Masuk')
@section('content')
<div class="portal-card max-w-md mx-auto"><h1 class="portal-title">Selamat datang kembali.</h1><p class="portal-muted mb-7">Masuk untuk melanjutkan perjalanan karier Anda.</p><x-portal.form :action="route('login.store')" class="space-y-5"><x-portal.field name="email" label="Email" type="email" autocomplete="email" required autofocus/><x-portal.field name="password" label="Kata sandi" type="password" autocomplete="current-password" required/><label class="flex gap-2 items-center text-sm"><input type="checkbox" name="remember" value="1">Ingat saya</label><button class="portal-button w-full">Masuk</button></x-portal.form><p class="portal-muted mt-6">Belum punya akun? <a class="text-primary underline" href="{{ route('register') }}">Daftar</a></p></div>
@endsection
