@extends('layouts.app')

@section("title") {{$post->title}} @endsection

@section('content')

<div class="container mt-5">
  <!-- Alert from edit -->
  @if (Session::has('success'))
  <div class="alert alert-success alert-dismissible" role="alert">
    <div>{{ Session::get('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @elseif (Session::has('error'))
  <div class="alert alert-danger alert-dismissible" role="alert">
    <div>{{ Session::get('error') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <!-- Post Info Card -->
  <div class="card mb-3">
    <div class="card-header">
      Post Info
    </div>
    <div class="card-body">
      <h5 class="card-title">Title: {{ $post->title }}</h5>
      <p class="card-text">
        {{ $post->description }}
      </p>
    </div>
  </div>

  <!-- Creator Info Card -->
  <div class="card mb-3">
    <div class="card-header">
      Creator Info
    </div>
    <div class="card-body">
      <h5 class="card-title">Name: {{ !is_null($post->user_id) ? $post->user->name : "Undefined" }}</h5>
      <p class="card-text">Email: {{ !is_null($post->user_id) ? $post->user->email : "Undefined" }}</p>
      <p class="card-text">
        Created At: {{ $post->created_at->setTimezone("Africa/Cairo")->format("F jS, Y h:i A") }}
      </p>
    </div>
  </div>
</div>
@endsection