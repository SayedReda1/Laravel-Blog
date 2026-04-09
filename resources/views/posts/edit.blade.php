@extends('layouts.app')

@section("title") Update Post @endsection

@section('content')
<!-- Post Info Card -->
<div class="container mt-5">
  <form method="post" action="{{route('posts.update', $post->id)}}">
    {{method_field('put')}}
    <input type="hidden" name="_token" value="{{csrf_token()}}">

    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="{{$post->title}}">
    </div>
    <div class="mb-3">
      <label for="desciption" class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="3">{{$post->description}}</textarea>
    </div>
    <div class="mb-3">
      <label for="user" class="form-label">Created by</label>
      <select name="user_id" class="form-select" required>
        <option value="">Undefined</option>
        @foreach ($users as $user)
        <option @selected($user->id == $post->user_id) value="{{$user->id}}">{{$user->name}}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
  </form>
</div>
@endsection