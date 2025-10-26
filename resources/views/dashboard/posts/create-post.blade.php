
@extends('layouts.dashboard')

@section('content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card col-md-12">

            @if (session('success'))
                <div class="alert alert-primary alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-header mb-0 mt-0">{{ $mode === 'create' ? 'Create Post' : 'Edit Post'}}</h5>
                </div>

                <div class="px-6">
                    <a class="btn btn-dark" href="{{ route('admin.posts') }}">Posts</a>
                </div>
            </div>

            <div class="card-body">
                <form  method="POST" enctype="multipart/form-data" action="{{ route('posts.store') }}">

                    @csrf

                    <div class="mb-4">
                        <label for="exampleFormControlSelect1" class="form-label">Select Category</label>
                        <select name="category_id" class="form-select" id="exampleFormControlSelect1" aria-label="Default select example">
                        <option>Select Category</option>
                            @foreach ($categories as $category)
                                <option {{ old('category_id', $post->category_id ?? '') == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        @if ($mode == 'edit')
                           <p> <img width="10%" src="{{ asset('storage/'.$post->thumb) }}" alt=""> </p>
                        @endif
                        <label for="formFile" class="form-label">Image</label>
                        <input class="form-control" type="file" name="image" id="formFile">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" value="{{ old('title', $post->title ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Slug</label>
                        <input type="text" disabled class="form-control" name="slug" value="{{ old('slug', $post->slug ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea rows="8" name="description" class="form-control">{{ old('description', $post->description ?? '') }}</textarea>
                    </div>


                    <div class="mb-4">
                        <label for="exampleFormControlSelect1" class="form-label">Status</label>
                        <select name="status" class="form-select" id="exampleFormControlSelect1" aria-label="Default select example">
                            <option {{ old('status', $post->status ?? '') == 'draft' ? 'selected' : '' }} value="draft">Draft</option>
                            @if (isAdmin())
                                <option {{ old('status', $post->status ?? '') == 'published' ? 'selected' : 'published' }} value="published">Published</option>
                                <option {{ old('status', $post->status ?? '') == 'scheduled' ? 'selected' : 'scheduled' }} value="scheduled">Scheduled</option>
                                <option {{ old('status', $post->status ?? '') == 'archived' ? 'selected' : 'archived' }} value="archived">Archived</option>
                            @endif
                        </select>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" name="is_featured" {{ old('is_featured', $post->is_featured ?? '') == '1' ? 'checked' : '' }} type="checkbox" value="1" id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                              Is Featured?
                            </label>
                        </div>
                    </div>

                    <div class="mb-4 mt-4">
                        <input type="hidden" name="id" value="{{ $post->id ?? '' }}">
                        <button type="submit" class="btn btn-primary mt-4">Submit</button>
                    </div>
                </form>
            </div>

          </div>
    </div>
    <!-- / Content -->

    <div class="content-backdrop fade"></div>
  </div>
@endsection
