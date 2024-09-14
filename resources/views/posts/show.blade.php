@extends('layouts.app')

@section("title") {{$post->title}} @endsection

@section('content')
<!-- Post Info Card -->
<div class="container mt-5">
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
      <h5 class="card-title">Created by: {{ $post->user->name ?? "Unknown" }}</h5>
      <p class="card-text">
        Created At: {{ $post->created_at->setTimezone("Africa/Cairo")->format("F jS, Y h:i A") }}
      </p>
    </div>
  </div>
</div>
@endsection