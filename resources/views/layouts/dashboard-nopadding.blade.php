
@extends('layouts.main')

@section('body')


    <livewire:components.topbar />

    <div class="mt-4">
        {{$slot}}
    </div>

    <x-dashboard.mobile-menu />


@endsection
