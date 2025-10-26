@extends('layouts.app')

@section('content')

<!-- section main content -->
<section class="main-content">
    <div class="container-xl">

        <div class="row gy-4">

            <div class="col-lg-8">

                <!-- post single -->
                <div class="post post-single">
                    <!-- post header -->
                    <div class="post-header">
                        <h1 class="title mt-0 mb-3">{{ $post->title }}</h1>
                        <ul class="meta list-inline mb-0">
                            <li class="list-inline-item"><a href="{{ route('user.posts', $post->user_id) }}">{{ $post->user->name }}</a></li>
                            <li class="list-inline-item"><a href="{{ route('category.posts', $post->category->slug )}}">{{ $post->category->name }}</a></li>
                            <li class="list-inline-item">{{ $post->created_at->format('d Y M') }}</li>
                        </ul>
                    </div>
                    <!-- featured image -->
                    <div class="featured-image">
                        <img src="{{ asset('storage/'.$post->image) }}" alt="post-title" />
                    </div>
                    <!-- post content -->
                    <div class="post-content clearfix">
                        <p>The European languages are members of the same family. Their separate existence is a myth. For science, music, sport, etc, Europe uses the same <a href="#">vocabulary</a>. The languages only differ in their grammar, their pronunciation and their most common words.</p>
                        <p>{{ $post->description }}</p>
                    </div>
                    <!-- post bottom section -->
                    <div class="post-bottom">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-6 col-12 text-center text-md-start">
                                <!-- tags -->
                                <a href="#" class="tag">#Trending</a>
                                <a href="#" class="tag">#Video</a>
                                <a href="#" class="tag">#Featured</a>
                            </div>
                            <div class="col-md-6 col-12">
                                <!-- social icons -->
                                <ul class="social-icons list-unstyled list-inline mb-0 float-md-end">
                                    <li class="list-inline-item"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li class="list-inline-item"><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li class="list-inline-item"><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    <li class="list-inline-item"><a href="#"><i class="fab fa-pinterest"></i></a></li>
                                    <li class="list-inline-item"><a href="#"><i class="fab fa-telegram-plane"></i></a></li>
                                    <li class="list-inline-item"><a href="#"><i class="far fa-envelope"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="spacer" data-height="50"></div>

                @if ($comments)
                    <div class="section-header">
                        <h3 class="section-title">Comments ({{$comments->count()}})</h3>
                    </div>

                    <!-- post comments -->
                    <div class="comments bordered padding-30 rounded">
                        <ul class="comments">
                            <!-- comment item -->
                            @foreach ($comments as $comment)
                                <li class="comment rounded">
                                    <div class="thumb">
                                        <img width="80px" src="{{ asset('storage/avatar.jpg') }}" alt="John Doe" />
                                    </div>
                                    <div class="details">
                                        <h4 class="name"><a href="#">{{ $comment->name }}</a></h4>
                                        <span class="date">{{ $comment->created_at->format('d M Y') }}</span>
                                        <p>{{ $comment->body }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="spacer" data-height="50"></div>

                <!-- section header -->
                <div class="section-header">
                    <h3 class="section-title">Leave Comment</h3>
                </div>
                <!-- comment form -->
                <div class="comment-form rounded bordered padding-30">

                    <form id="comment-form" class="comment-form" method="post" action="{{ route('comments.store', $post->slug) }}">
                        @csrf
                        @method('POST')

                        <div class="messages"></div>

                        <div class="row">

                            <div class="column col-md-12">
                                <!-- Comment textarea -->
                                <div class="form-group">
                                    <textarea name="body" id="body" class="form-control" rows="4" placeholder="Your comment here..." required="required"></textarea>
                                </div>
                            </div>

                            <div class="column col-md-12">
                                <!-- Email input -->
                                <div class="form-group">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email address" required="required">
                                </div>
                            </div>

                            <div class="column col-md-12">
                                <!-- Email input -->
                                <div class="form-group">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Your name" required="required">
                                </div>
                            </div>

                        </div>

                        <button type="submit" name="submit" id="submit" value="Submit" class="btn btn-default">Submit</button><!-- Submit Button -->

                    </form>
                </div>

            </div>

            <div class="col-lg-4">

                <!-- sidebar -->
                @include('front.components.sidebar')

            </div>

        </div>

    </div>
</section>

@endsection
