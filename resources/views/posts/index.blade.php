@extends('layouts.app')

@section("title") Posts @endsection

@section('content')
<!-- Body -->
<div class="container mt-5">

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

  <a href="{{route('posts.create')}}" class="btn btn-success mb-3">Create post</a>

  <!-- Posts -->
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Title</th>
        <th scope="col">Created by</th>
        <th scope="col">Created at</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      @if (!$posts->isEmpty())
      @foreach ($posts as $post)
      <tr>
        <th>{{ $post->id }}</th>
        <td>{{ $post->title }}</td>
        <td>{{ !is_null($post->user_id) ? $post->user->name : "Undefined" }}</td>
        <td>{{ $post->created_at->setTimezone("Africa/Cairo")->format("F jS, Y h:i A") }}</td>
        <td>
          <a href="{{route('posts.show', $post->id)}}" class="btn btn-info">
            View
          </a>
          <a href="{{route('posts.edit', $post->id)}}" class="btn btn-primary">
            Edit
          </a>
          <form action="{{route('posts.destroy', $post->id)}}" method="post" class="d-inline delete-form">
            {{method_field('delete')}}
            <input type="hidden" name="_token" value="{{csrf_token()}}">
            <button type="submit" class="btn btn-danger">Delete</button>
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

  <!-- Modal -->
  <!-- <div class="modal fade" tabindex="-1" id="delete-modal">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Delete Post</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>You will delete this post <strong>PERMENENTLY!</strong></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" id="modal-delete-btn">Delete</button>
        </div>
      </div>
    </div>
  </div> -->

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      Swal.fire({
        title: "Are you sure to delete this post?",
        icon: "question",
        confirmButtonText: "Delete",
        confirmButtonColor: "#dc3545",
        showCancelButton: true,
      }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
          form.submit();
        }
      });
    });
  });
</script>
@endsection