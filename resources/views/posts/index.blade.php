@extends('layouts.app')

@section("title") Posts @endsection

@section('content')
<!-- Body -->
<div class="container mt-5">

  @if (Session::has('success-msg'))
  <div class="alert alert-success alert-dismissible" role="alert">
    <div>{{ Session::get('success-msg') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <a href="{{route('posts.create')}}" class="btn btn-success mb-3">Create post</a>

  <!-- Posts -->
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Title</th>
        <th scope="col">Author</th>
        <th scope="col">Created at</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      @if (!empty($posts))
      @foreach ($posts as $post)
      <tr>
        <th>{{ $post['id'] }}</th>
        <td>{{ $post['title'] }}</td>
        <td>{{ $post['author'] }}</td>
        <td>{{ $post['created_at'] }}</td>
        <td>
          <a href="{{route('posts.show', $post['id'])}}" class="btn btn-info">
            View
          </a>
          <a href="{{route('posts.edit', $post['id'])}}" class="btn btn-primary">
            Edit
          </a>
          <form action="{{route('posts.destroy', $post['id'])}}" method="post" class="d-inline">
            {{method_field('delete')}}
            <input type="hidden" name="_token" value="{{csrf_token()}}">
            <button type="submit" class="btn btn-danger">Remove</button>
          </form>
        </td>
      </tr>
      @endforeach
      @else
      <tr>
        <td colspan="5" class="text-center">No posts yet!</td>
      </tr>
      @endif
    </tbody>
  </table>
</div>
@endsection