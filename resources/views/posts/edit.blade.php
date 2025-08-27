<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('posts.index') }}">CRUDPosts</a>
    </div>
  </nav>

  {{-- Form Container --}}
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">

        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-body p-4">
            <h3 class="mb-4 text-center">✏️ Update Post</h3>

            <form action="{{ route('posts.update', $post->id) }}" method="post">
              @csrf
              @method('PUT')

              {{-- Title --}}
              <div class="mb-3">
                <label for="title" class="form-label fw-semibold">Title</label>
                <input 
                  type="text" 
                  class="form-control @error('title') is-invalid @enderror" 
                  id="title" 
                  name="title"
                  value="{{ old('title', $post->title) }}" 
                  required
                >
                @error('title')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- Body --}}
              <div class="mb-3">
                <label for="body" class="form-label fw-semibold">Body</label>
                <textarea 
                  class="form-control @error('body') is-invalid @enderror" 
                  id="body" 
                  name="body" 
                  rows="5" 
                  required>{{ old('body', $post->body) }}</textarea>
                @error('body')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- Buttons --}}
              <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Post</button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>
