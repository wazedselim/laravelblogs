@extends('layouts.app')

@section('content')

<section class="page-header">
    <div class="container-xl">
        <div class="text-center">
            <h1 class="mt-0 mb-2">{{ $category->name }} - ({{ $posts->count() }})</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item">Home</li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">{{ $category->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</section>


<!-- section main content -->
<section class="main-content">
    <div class="container-xl">

        <div class="row gy-4">

            <div class="col-lg-8">

                <div class="row gy-4">
                    @foreach ($posts as $post)
                        <div class="col-sm-6">
                            <!-- post -->
                            <div class="post post-grid rounded bordered">
                                <div class="thumb top-rounded">
                                    <a href="{{ route('post.details', $post->slug) }}">
                                        <div class="inner">
                                            <img src="{{ asset('storage/'.$post->image) }}" alt="post-title" />
                                        </div>
                                    </a>
                                </div>
                                <div class="details">
                                    <ul class="meta list-inline mb-0">
                                        <li class="list-inline-item">
                                            <a href="{{ route('user.posts', $post->user_id) }}">
                                               {{ $post->user->name }}
                                            </a>
                                        </li>
                                        <li class="list-inline-item">{{ $post->created_at->format('d M Y') }}</li>
                                    </ul>
                                    <h5 class="post-title mb-3 mt-3"><a href="{{ route('post.details', $post->slug) }}">{{$post->title}}</a></h5>
                                    <p class="excerpt mb-0">{{Str::limit($post->description, '70')}}</p>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

                <nav>
                    {{ $posts->links() }}
                </nav>

            </div>

            <div class="col-lg-4">

                <!-- sidebar -->
                @include('front.components.sidebar')

            </div>

        </div>

    </div>
</section>


@endsection
