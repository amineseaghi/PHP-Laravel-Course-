@extends('layouts.app')

@section('title') Show @endsection

@section('content')

<div class="card mt-4">
  <div class="card-header">
    Post info
  </div>
  <div class="card-body">
    <h5 class="card-title">Title : {{$post->title}}</h5>
    <p class="card-text">Description : {{$post->description}}.</p>
  </div>
</div>

<div class="card mt-4">
  <div class="card-header">
    Post Creator info
  </div>
  <div class="card-body">
    <h5 class="card-title">Named : {{$post->user->name}}</h5>
    <p class="card-text">Email : aminesea@gmail.com</p>
    <p class="card-text">Created_At : 2026-10-10 08-10-13</p>
  </div>

@endsection
