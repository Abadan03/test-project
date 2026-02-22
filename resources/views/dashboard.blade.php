@extends('layouts.app')

@section('content')

<section>
    <div>
        @if(auth('admin')->check())
            <h1>Selamat datang kembali, {{ auth('admin')->user()->username }}</h1>
            
        @endif

    </div>
</section>

@endsection

