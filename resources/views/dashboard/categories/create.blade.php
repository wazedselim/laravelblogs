@extends('layouts.dashboard')

@section('content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card col-md-6 mx-auto">

            @if (session('success'))
                <div class="alert alert-primary alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center px-4">
                <div>
                    <h5 class="card-header mb-0 mt-0">{{ $mode === 'create' ? 'Create Category' : 'Edit Category'}}</h5>
                </div>

                <div>
                    <a class="btn btn-dark" href="{{ route('categories.index') }}">Categories</a>
                </div>
            </div>

            <div class="card-body">
                <form method="post" action="{{ $mode == 'create' ? route('categories.store') : route('categories.update', $edit) }}">

                    @csrf
                    @if ($mode === 'create')
                        @method('POST')
                    @else
                        @method('PUT')
                    @endif

                    <div class="mb-1">
                        <label for="exampleFormControlSelect1" class="form-label">Categories</label>
                        <select name="parent_id" class="form-select" id="exampleFormControlSelect1" aria-label="Default select example">
                        <option>Select Category</option>
                            @foreach ($categories as $category)
                                <option {{ $category->id == (old('parent_id', $edit->parent_id ?? '')) ? 'selected' : '' }} value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="defaultFormControlHelp" class="form-text mb-4">
                        If you leave this blank this will be count as category
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $edit->name ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Slug</label>
                        <input type="text" class="form-control" name="slug" value="{{ old('slug', $edit->slug ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>

          </div>
    </div>
    <!-- / Content -->

    <div class="content-backdrop fade"></div>
  </div>
@endsection
