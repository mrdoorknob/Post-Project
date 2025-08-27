<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
  <title>Posts</title>
</head>
<body>
  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('posts.index') }}">CRUDPosts</a>
      <div class="d-flex">
        <a class="btn btn-success btn-sm" href="{{ route('posts.create') }}">➕ Add Post</a>
      </div>
    </div>
  </nav>

  {{-- Container --}}
  <div class="container my-5">
    <h2 class="mb-4 fw-bold">📋 All Posts</h2>

    <div class="row g-4">
      @forelse ($posts as $post)
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-semibold">{{ $post->title }}</h5>
              <p class="card-text text-muted flex-grow-1">{{ Str::limit($post->body, 120) }}</p>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between">
              <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
              <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
              </form>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center">
          <p class="text-muted">No posts available yet.</p>
          <a href="{{ route('posts.create') }}" class="btn btn-primary">➕ Create your first post</a>
        </div>
      @endforelse
    </div>
  </div>
</body>
</html>
