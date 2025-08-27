@extends('layouts.app') {{-- assuming you have a layout with nav --}}

@section('content')
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
          <h3 class="mb-4 text-center">➕ Add a New Post</h3>

          <form action="{{ route('posts.store') }}" method="post">
            @csrf

            {{-- Title --}}
            <div class="mb-3">
              <label for="title" class="form-label fw-semibold">Title</label>
              <input 
                type="text" 
                class="form-control @error('title') is-invalid @enderror" 
                id="title" 
                name="title" 
                placeholder="Enter post title"
                value="{{ old('title') }}" 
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
                placeholder="Write something..." 
                required>{{ old('body') }}</textarea>
              @error('body')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Buttons --}}
            <div class="d-flex justify-content-between mt-4">
              <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                Cancel
              </a>
              <button type="submit" class="btn btn-primary">
                Create Post
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
