@extends('layouts.app')
@section('title', 'Edit listing — '.$property->title)

@section('content')
    <livewire:owner.property-form :property="$property" />
@endsection
