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


        <form id="filterForm" method="get" action="{{ route('admin.users') }}">
            <div class="row mb-3">
                <div class="col-md-4">
                    <select name="status" class="form-select bg-white" id="statusSelect" aria-label="Default select example">
                        <option value="">Status</option>
                        <option {{ request('status') === 'active' ? 'selected' : '' }} value="active">Active</option>
                        <option {{ request('status') === 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-md-4"></div>
                <div class="col-md-4">
                    <div class="input-group bg-white">
                        <input type="text" class="form-control" name="name" value="{{ request('name') }}" aria-label="Text input with segmented dropdown button">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
                    </div>
                </div>
            </div>
        </form>


        <div class="card">
            <div class="px-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-header mb-0 mt-0 pl-0">Users</h5>
                    </div>

                    <div class="px-5">
                        <a href="{{ route('users.create' )}}" class="btn btn-dark"><i class="bi bi-plus-circle-fill"></i> &nbsp; Create New</a>
                    </div>
                </div>
            </div>
            <div class="table-responsive text-nowrap">
              <table class="table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Joining Date</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody class="table-border-bottom-0">

                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center">
                                    <div class="mr-2">
                                        <div class="avatar-user" style="--size:50px; --img:url({{asset('storage/'.$user->avatar)}})"></div>
                                        {{-- <img width="60px" src="{{asset('storage/'.$user->avatar)}}" alt=""> --}}
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $user->name }}</h6>
                                        <p> {{$user->posts_count}} Posts</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mb-1">{{ $user->email }}</p>
                            </td>
                            <td>
                                @if ($user->status == 'active')
                                    <span class="badge bg-primary"><i class="bi bi-check-circle-fill"></i> Active</span>
                                @else
                                    <span class="badge bg-secondary"><i class="bi bi-x-circle-fill"></i> Inactive</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="icon-base bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('users.edit', $user) }}">
                                            <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                                        </a>

                                        <form method="post" action="{{ route('users.delete', $user->id) }}">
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
            {{$users->links()}}
        </div>

    </div>
    <!-- / Content -->

    <div class="content-backdrop fade"></div>
  </div>
@endsection
