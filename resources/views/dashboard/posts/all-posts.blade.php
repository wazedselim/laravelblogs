@extends('layouts.dashboard')

@section('content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <form id="filterForm" method="get" action="{{ route('admin.posts') }}">
            <div class="row mb-2">
                @if (auth()->user()->role == 'admin')
                <div class="col-md-3">
                    <select name="user_id" class="form-select bg-white inputSelect" id="exampleFormControlSelect1" aria-label="Default select example">
                        <option value="">Authors</option>
                        @foreach ($users as $user)
                            <option {{ request('user_id') == $user->id ? 'selected' : '' }} value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                @else
                <div class="col-md-3"></div>
                @endif
                <div class="col-md-3">
                    <select name="category_id" class="form-select bg-white inputSelect" id="exampleFormControlSelect1" aria-label="Default select example">
                    <option value="">Category</option>
                        @foreach ($categories as $category)
                            <option {{ request('category_id') == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select bg-white inputSelect" id="exampleFormControlSelect1" aria-label="Default select example">
                        <option value="">Status</option>
                        <option {{ request('status') === 'draft' ? 'selected' : '' }} value="draft">Draft</option>
                        <option {{ request('status') === 'published' ? 'selected' : '' }} value="published">Published</option>
                        <option {{ request('status') === 'scheduled' ? 'selected' : '' }} value="scheduled">Scheduled</option>
                        <option {{ request('status') === 'archived' ? 'selected' : '' }} value="archived">Archived</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="input-group bg-white">
                        <input type="text" class="form-control" name="title" value="{{ request('title') }}" aria-label="Text input with segmented dropdown button">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
                    </div>
                </div>
            </div>
        </form>


        <div class="card">
            <div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-header mb-0 mt-0 pl-0">Posts</h5>
                    </div>

                    <div class="px-6">
                        <a class="btn btn-dark" href="{{ route('posts.create') }}">Create New</a>
                    </div>
                </div>
            </div>
            <div class="table-responsive text-nowrap">
              <table class="table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Publish Date</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody class="table-border-bottom-0">

                    @forelse ($posts as $post)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if (Storage::disk('public')->exists($post->thumb))
                                    <img width="100px" class="img-thumbnail" src="{{ asset('storage/'.$post->thumb) }}" alt="Post Image">
                                @else
                                    <img class="img-thumbnail" src="{{ asset('storage/image-not-found.png') }}" alt="Post Image">
                                @endif
                            </td>
                            <td>
                                <p class="mb-1">

                                    <span class="pr-3 text-dark font-weight-bold"><i class="bi bi-folder"></i> {{ $post->category->name }} </span>

                                    @if ($post->total_views != 0)
                                        &emsp; <span class="pr-3 text-dark font-weight-bold"><i class="bi bi-eye"></i> {{ $post->total_views }} </span>
                                    @endif

                                    @if ($post->is_featured == 0)
                                        &emsp; <span class="ml-2 text-dark font-weight-bold"><i class="bi bi-check-circle text-grey"></i> Featured</span>
                                    @endif
                                </p>
                                {{ $post->title }}
                            </td>
                            <td><i class="bi bi-person-circle"></i> {{ $post->user->name }}</td>
                            <td>
                                @if ($post->status == 'draft')
                                    <span class="badge bg-secondary"><i class="bi bi-pencil"></i> Draft</span>
                                @elseif ($post->status == 'published')
                                    <span class="badge bg-primary"><i class="bi bi-check-circle-fill"></i> Published</span>
                                @elseif ($post->status == 'scheduled')
                                    <span class="badge bg-warning"><i class="bi bi-clock"></i> Scheduled</span>
                                @elseif ($post->status == 'archived')
                                    <span class="badge bg-info">Archived</span>
                                @endif
                            </td>
                            <td>{{ $post->published_at != NULL ? $post->published_at->format('d M Y, h:i') : '' }}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="icon-base bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('posts.edit', $post) }}">
                                            <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                                        </a>

                                        <form method="post" action="{{ route('posts.delete', $post->id) }}">
                                            @csrf
                                            @method('DELETE')

                                            <button class="dropdown-item" type="submit" onclick="confirm('Are you sure?')">
                                                <i class="icon-base bx bx-trash me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-10">No Data Found!</td>
                        </tr>
                    @endforelse

                </tbody>
              </table>
            </div>
        </div>

        <div class="my-4">
            {{$posts->links()}}
        </div>

    </div>
    <!-- / Content -->

    <div class="content-backdrop fade"></div>
  </div>
@endsection
