@extends('layouts.app')

@section('content')
    @include('sections.hero')
    <x-ui.separator aria-hidden="true" />
    @include('sections.services')
    <x-ui.separator aria-hidden="true" />
    @include('sections.about')
    <x-ui.separator aria-hidden="true" />
    @include('sections.contact')
@endsection
