@extends('layouts.app')

@section("title") Create Post @endsection

@section('content')
<!-- Post Info Card -->
<div class="container mt-5">
  <form method="post" action="{{route('posts.store')}}">
    @csrf
    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="desciption" class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
      <label for="user" class="form-label">Created by</label>
      <select class="form-select" name="user_id">
        <option value="">undefined</option>
        @foreach ($users as $user)
        <option value="{{$user->id}}">{{$user->name}}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-success">Create</button>
  </form>
</div>
@endsection