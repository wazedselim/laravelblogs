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

        <div class="card">
            <div class="px-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-header mb-0 mt-0 pl-0">Comments</h5>
                    </div>

                    <div class="px-5">

                    </div>
                </div>
            </div>
            <div class="table-responsive text-nowrap">
              <table class="table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Post</th>
                    <th>User</th>
                    <th>Body</th>
                    <th>Date</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody class="table-border-bottom-0">

                    @forelse ($comments as $comment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <p class="mb-1">{{ $comment->post->title }}</p>
                            </td>
                            <td>
                                <p class="mb-1">{{ $comment->name }}</p>
                                <p class="mb-1">{{ $comment->email }}</p>
                            </td>
                            <td>
                                <p class="mb-1">{{ $comment->body }}</p>
                            </td>
                            <td>{{ $comment->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="icon-base bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <form method="post" action="{{ route('comments.delete', $comment->id) }}">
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
                            <td colspan="6" class="text-center text-muted py-6">No data found!</td>
                        </tr>
                    @endforelse

                </tbody>
              </table>
            </div>
        </div>

        <div class="my-4">
            {{$comments->links()}}
        </div>

    </div>
    <!-- / Content -->

    <div class="content-backdrop fade"></div>
  </div>
@endsection
