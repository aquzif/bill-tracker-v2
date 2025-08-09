
@extends('layouts.main')

@section('body')


    <x-dashboard.topbar />

    <div class="mt-4">
        {{$slot}}
    </div>

    <x-dashboard.mobile-menu />


@endsection
