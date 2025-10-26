@extends('layouts.app')

@section('content')
<!-- hero section -->
<section id="hero">

    <div class="container-xl">

        <div class="row gy-4">

            <div class="col-lg-8">

                @php
                    $first_post = $hero_posts->first();
                    $other_hero_posts = $hero_posts->skip(1);
                @endphp

                <!-- featured post large -->
                @if ($first_post)
                    <div class="post featured-post-lg">
                        <div class="details clearfix">
                            <a href="{{ route('category.posts', $first_post->category->slug) }}" class="category-badge">{{ $first_post->category->name }}</a>
                            <h2 class="post-title"><a href="{{ route('post.details', $first_post->slug) }}">{{ $first_post->title }}</a></h2>
                            <ul class="meta list-inline mb-0">
                                <li class="list-inline-item"><a href="{{ route('user.posts', $first_post->user->id) }}">{{ $first_post->user->name}}</a></li>
                                <li class="list-inline-item">{{ $first_post->created_at != NULL ? $first_post->created_at->format('d M Y') : '' }}</li>
                            </ul>
                        </div>
                        <a href="{{ route('post.details', $first_post->slug) }}">
                            <div class="thumb rounded">
                                <div class="inner data-bg-image" data-bg-image="{{ asset('storage/'.$first_post->image) }}"></div>
                            </div>
                        </a>
                    </div>
                @endif

            </div>

            <div class="col-lg-4">

                <!-- post tabs -->
                <div class="post-tabs rounded bordered">

                    @foreach ($other_hero_posts as $hero_post)
                        <div class="post post-list-sm square">
                            <div class="thumb rounded">
                                <a href="{{ route('post.details', $hero_post->slug) }}">
                                    <div class="inner">
                                        <img src="{{ asset('storage/'.$hero_post->thumb) }}" alt="post-title" />
                                    </div>
                                </a>
                            </div>
                            <div class="details clearfix">
                                <h6 class="post-title my-0"><a href="{{ route('post.details', $hero_post->slug) }}">{{ $hero_post->title }}</a></h6>
                                <ul class="meta list-inline mt-1 mb-0">
                                    <li class="list-inline-item">{{ $hero_post->created_at->format('d M Y') }}</li>
                                </ul>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

        </div>

    </div>

</section>

<!-- section main content -->
<section class="main-content">
    <div class="container-xl">

        <div class="row gy-4">

            <div class="col-lg-8">

                <!-- section header -->
                <div class="section-header">
                    <h3 class="section-title">Editor’s Pick</h3>
                    <img src="{{asset('app/images/wave.svg')}}" class="wave" alt="wave" />
                </div>

                @php
                    $featured_first_post = $featured_posts->first();
                    $featured_posts = $featured_posts->skip(1);
                @endphp

                <div class="padding-30 rounded bordered">
                    <div class="row gy-5">
                        <div class="col-sm-6">
                            <!-- post -->
                            @if ($featured_first_post)
                                <div class="post">
                                    <div class="thumb rounded">
                                        <a href="{{ route('category.posts', $featured_first_post->category->slug) }}" class="category-badge position-absolute">{{ $featured_first_post->category->name }}</a>
                                        <span class="post-format">
                                            <i class="icon-picture"></i>
                                        </span>
                                        <a href="{{ route('post.details', $featured_first_post->slug) }}">
                                            <div class="inner">
                                                <img src="{{ asset('storage/'.$featured_first_post->image) }}" alt="post-title" />
                                            </div>
                                        </a>
                                    </div>
                                    <ul class="meta list-inline mt-4 mb-0">
                                        <li class="list-inline-item">
                                            <a href="{{ route('user.posts', $featured_first_post->user->id) }}">
                                                {{-- <img src="{{ asset('storage/'.$featured_first_post->user->avatar) }}" class="author" alt="author"/> --}}
                                                {{$featured_first_post->user->name}}
                                            </a>
                                        </li>
                                        <li class="list-inline-item">{{ $featured_first_post->created_at->format('d M Y') }}</li>
                                    </ul>
                                    <h5 class="post-title mb-3 mt-3"><a href="{{ route('post.details', $featured_first_post->slug) }}">{{ $featured_first_post->title }}</a></h5>
                                    <p class="excerpt mb-0">{{ Str::limit($featured_first_post->description, 200, '...') }}</p>
                                </div>
                            @endif
                        </div>
                        <div class="col-sm-6">

                            @foreach ($featured_posts as $featured_post)
                                <div class="post post-list-sm square">
                                    <div class="thumb rounded">
                                        <a href="{{ route('post.details', $featured_post->slug) }}">
                                            <div class="inner">
                                                <img src="{{ asset('storage/'.$featured_post->image) }}" alt="post-title" />
                                            </div>
                                        </a>
                                    </div>
                                    <div class="details clearfix">
                                        <h6 class="post-title my-0"><a href="{{ route('post.details', $featured_post->slug) }}">{{ $featured_post->title }}</a></h6>
                                        <ul class="meta list-inline mt-1 mb-0">
                                            <li class="list-inline-item">{{ $featured_post->created_at->format('d M Y') }}</li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <div class="spacer" data-height="50"></div>


                <!-- section header -->
                <div class="section-header">
                    <h3 class="section-title">Latest Posts</h3>
                    <img src="{{asset('app/images/wave.svg')}}" class="wave" alt="wave" />
                </div>

                <div class="padding-30 rounded bordered">

                    <div class="row">

                        @foreach ($latest_posts as $latest_post)
                            <div class="col-md-12 col-sm-6">
                                <!-- post -->
                                <div class="post post-list clearfix">
                                    <div class="thumb rounded">
                                        <span class="post-format-sm">
                                            <i class="icon-picture"></i>
                                        </span>
                                        <a href="{{ route('post.details', $latest_post->slug) }}">
                                            <div class="inner">
                                                <img src="{{ asset('storage/'.$latest_post->image) }}" alt="post-title" />
                                            </div>
                                        </a>
                                    </div>
                                    <div class="details">
                                        <ul class="meta list-inline mb-3">
                                            <li class="list-inline-item"><a href="{{ route('user.posts', $latest_post->user_id) }}">
                                                {{ $latest_post->user->name }}</a>
                                            </li>
                                            <li class="list-inline-item"><a href="{{ route('category.posts', $latest_post->category->slug) }}">{{ $latest_post->category->name }}</a></li>
                                            <li class="list-inline-item">{{ $latest_post->created_at->format('d M Y') }}</li>
                                        </ul>
                                        <h5 class="post-title"><a href="{{ route('post.details', $latest_post->slug) }}">{{ $latest_post->title }}</a></h5>
                                        <p class="excerpt mb-0">{{ Str::limit($latest_post->details, 150, '....') }}</p>
                                        <div class="post-bottom clearfix d-flex align-items-center">
                                            <div class="social-share me-auto">
                                                <button class="toggle-button icon-share"></button>
                                                <ul class="icons list-unstyled list-inline mb-0">
                                                    <li class="list-inline-item"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                    <li class="list-inline-item"><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    <li class="list-inline-item"><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                    <li class="list-inline-item"><a href="#"><i class="fab fa-pinterest"></i></a></li>
                                                    <li class="list-inline-item"><a href="#"><i class="fab fa-telegram-plane"></i></a></li>
                                                    <li class="list-inline-item"><a href="#"><i class="far fa-envelope"></i></a></li>
                                                </ul>
                                            </div>
                                            <div class="more-button float-end">
                                                <a href="{{ route('post.details', $latest_post->slug) }}"><span class="icon-options"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div
                    >
                    <!-- load more button -->
                    <div class="text-center d-none">
                        <button class="btn btn-simple">Load More</button>
                    </div>

                </div>

            </div>
            <div class="col-lg-4">

                <!-- sidebar -->
                @include('front.components.sidebar')

            </div>

        </div>

    </div>
</section>

<!-- instagram feed -->
<div class="instagram">
    <div class="container-xl">
        <!-- button -->
        <a href="#" class="btn btn-default btn-instagram">@Katen on Instagram</a>
        <!-- images -->
        <div class="instagram-feed d-flex flex-wrap">
            <div class="insta-item col-sm-2 col-6 col-md-2">
                <a href="#">
                    <img src="images/insta/insta-1.jpg" alt="insta-title" />
                </a>
            </div>
            <div class="insta-item col-sm-2 col-6 col-md-2">
                <a href="#">
                    <img src="images/insta/insta-2.jpg" alt="insta-title" />
                </a>
            </div>
            <div class="insta-item col-sm-2 col-6 col-md-2">
                <a href="#">
                    <img src="images/insta/insta-3.jpg" alt="insta-title" />
                </a>
            </div>
            <div class="insta-item col-sm-2 col-6 col-md-2">
                <a href="#">
                    <img src="images/insta/insta-4.jpg" alt="insta-title" />
                </a>
            </div>
            <div class="insta-item col-sm-2 col-6 col-md-2">
                <a href="#">
                    <img src="images/insta/insta-5.jpg" alt="insta-title" />
                </a>
            </div>
            <div class="insta-item col-sm-2 col-6 col-md-2">
                <a href="#">
                    <img src="images/insta/insta-6.jpg" alt="insta-title" />
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
