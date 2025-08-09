
@extends('layouts.main')

@section('body')


    <x-dashboard.topbar />

    <div class="m-4">
        {{$slot}}
    </div>

    <x-dashboard.mobile-menu />


@endsection
