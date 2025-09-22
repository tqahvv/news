@extends('layouts.client')

@section('title', 'Chi tiết bài viết')

@section('content')
    <main>
        <div class="border-bottom border-primary border-1 opacity-1"></div>

        <section class="pb-3 pb-lg-5">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <a href="#" class="badge bg-danger mb-2"><i
                                class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                        <h1 style="text-align: center">{{ $post->title }}</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="pt-0">
            <div class="container position-relative" data-sticky-container>
                <div class="row">
                    <!-- Left sidebar START -->
                    <div class="col-lg-2">
                        <div class="text-start text-lg-center mb-5" data-sticky data-margin-top="80" data-sticky-for="991">
                            <!-- Author info -->
                            <div class="position-relative">
                                <div class="avatar avatar-xl">
                                    <img class="avatar-img rounded-circle"
                                        src="{{ asset('assets/client/images/avatar/03.jpg') }}" alt="avatar">
                                </div>
                                <a href="#" class="h5 stretched-link mt-2 mb-0 d-block">{{ $post->user->name }}</a>
                                {{-- <p>{{ $post->user->role->name }}</p> --}}
                            </div>
                            <hr class="d-none d-lg-block">
                            <!-- Card info -->
                            <ul class="list-inline list-unstyled">
                                <li class="list-inline-item d-lg-block my-lg-2">{{ $post->created_at->format('d-m-Y') }}
                                </li>
                                <li class="list-inline-item d-lg-block my-lg-2">5 min read</li>
                                <li class="list-inline-item d-lg-block my-lg-2"><a href="#" class="text-body"><i
                                            class="far fa-heart me-1"></i></a> 266</li>
                                <li class="list-inline-item d-lg-block my-lg-2"><i class="far fa-eye me-1"></i> 2344 Views
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Left sidebar END -->
                    <!-- Main Content START -->
                    <div class="col-lg-7 mb-5">
                        <p>{!! $post->content !!}</p>
                        <!-- Image -->
                        <figure class="figure mt-2">
                            <a href="{{ $post->featured_image_url }}" data-glightbox data-gallery="image-popup">
                                <img class="rounded" src="{{ $post->featured_image_url }}" alt="Image">
                            </a>
                            {{-- <figcaption class="figure-caption text-center">(Image via: <a class="text-reset" href="#">pexels.com</a>)</figcaption> --}}
                        </figure>

                        <div class="row g-0">
                            <div class="col-sm-6 bg-primary-soft p-4 position-relative border-end border-1 rounded-start">
                                <span><i class="bi bi-arrow-left me-3 rtl-flip"></i>Bài viết trước</span>
                            </div>
                            <div class="col-sm-6 bg-primary-soft p-4 position-relative text-sm-end rounded-end">
                                <span>Biết viết sau<i class="bi bi-arrow-right ms-3 rtl-flip"></i></span>
                            </div>
                        </div>

                        <!-- Related post START -->
                        <div class="mt-5">
                            <h2 class="my-3"><i class="bi bi-symmetry-vertical me-2"></i>Bài viết liên quan</h2>
                            <div class="tiny-slider arrow-hover arrow-blur arrow-white arrow-round">
                                <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="24"
                                    data-arrow="true" data-dots="false" data-items-xl="2" data-items-xs="1">

                                    <!-- Card item START -->
                                    @foreach ($relatedPosts as $item)
                                        <div class="card">
                                            <!-- Card img -->
                                            <div class="position-relative">
                                                <img class="card-img" src="{{ $item->featured_image_url }}"
                                                    alt="Card image">
                                            </div>
                                            <div class="card-body px-0 pt-3">
                                                <h5 class="card-title"><a href="post-single-2.html"
                                                        class="btn-link text-reset stretched-link fw-bold">{{ $item->title }}</a>
                                                </h5>
                                                <!-- Card info -->
                                                <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                                    <li class="nav-item">
                                                        <div class="nav-link">
                                                            <div class="d-flex align-items-center position-relative">
                                                                <div class="avatar avatar-xs">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="{{ asset('assets/client/images/avatar/07.jpg') }}"
                                                                        alt="avatar">
                                                                </div>
                                                                <span class="ms-3">by <a href="#"
                                                                        class="stretched-link text-reset btn-link">{{ $item->user->name }}</a></span>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="nav-item">{{ $item->created_at->format('d-m-Y') }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <hr>
                        <hr>
                        <div>
                            <h3>{{ $post->comments->count() }} bình luận</h3>
                            <!-- Comment level 1-->
                            @foreach ($post->comments as $comment)
                                <div class="my-4 d-flex">
                                    <img class="avatar avatar-md rounded-circle float-start me-3"
                                        src="{{ asset('assets/client/images/avatar/01.jpg') }}" alt="avatar">
                                    <div>
                                        <div class="mb-2">
                                            <h5 class="m-0">{{ $comment->name }}</h5>
                                            <span
                                                class="me-3 small">{{ $comment->created_at->format('h:i A d-m-Y') }}</span>
                                            {{-- <a href="#" class="text-body fw-normal">Reply</a> --}}
                                        </div>
                                        <p>{{ $comment->content }}</p>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div>
                            <h3>Viết bình luận cho bài viết</h3>
                            <small>---</small>
                            <form class="row g-3 mt-2" action="{{ route('posts.comment', $post->id) }}" method="POST">
                                @csrf
                                <div class="col-12" style="margin-bottom: 15px">
                                    <label class="form-label">Bình luận của bạn *</label>
                                    <textarea name="content" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="col-md-9">

                                    <input type="text" class="form-control" name="name" aria-label="First name"
                                        placeholder="Họ và tên *">
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary">Gửi bình luận</button>
                                </div>

                            </form>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div data-sticky data-margin-top="80" data-sticky-for="991">
                            <h4>Share this article</h4>
                            <ul class="nav text-white-force">
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-facebook"
                                        href="#">
                                        <i class="fab fa-facebook-square align-middle"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-twitter"
                                        href="#">
                                        <i class="fab fa-twitter-square align-middle"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-linkedin"
                                        href="#">
                                        <i class="fab fa-linkedin align-middle"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-pinterest"
                                        href="#">
                                        <i class="fab fa-pinterest align-middle"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-primary"
                                        href="#">
                                        <i class="far fa-envelope align-middle"></i>
                                    </a>
                                </li>
                            </ul>
                            <div class="mt-4">
                                <a href="#" class="d-block card-img-flash">
                                    <img src="{{ asset('assets/client/images/adv.png') }}" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
