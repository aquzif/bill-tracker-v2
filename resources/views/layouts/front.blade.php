
@extends('layouts.main')

@auth
    @php
        header("Location: " . URL::to(route('dashboard')), true, 302);
        exit();
    @endphp
@endauth

@section('body')
        @if (Route::has('login'))
            <div class="text-center mt-32">
                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="inline-block px-5 py-1.5  rounded-sm text-sm leading-normal

                        bg-blue-500 text-white hover:bg-blue-600 focus:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5  rounded-sm text-sm leading-normal

                        bg-blue-500 text-white hover:bg-blue-600 focus:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Log in
                    </a>
                @endauth
            </div>
        @endif

@endsection
