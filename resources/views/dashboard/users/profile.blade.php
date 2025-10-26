
@extends('layouts.dashboard')

@section('content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card col-md-8 mx-auto">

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
                    <h5 class="card-header mb-0 mt-0">Update Profile</h5>
                </div>
            </div>

            <div class="card-body">
                <form  method="POST" enctype="multipart/form-data" action="{{ route('users.update') }}">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <p> <img width="60px" src="{{asset('storage/'.$user->avatar)}}" alt=""></p>
                        <label for="formFile" class="form-label">Avatar</label>
                        <input class="form-control" type="file" name="image" id="formFile">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $user->name ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" name="email" value="{{ old('email', $user->email ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Bio</label>
                        <textarea rows="4" name="bio" class="form-control">{{old('bio', $user->bio ?? '')}}</textarea>
                    </div>

                    <div class="mb-4 mt-5">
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
