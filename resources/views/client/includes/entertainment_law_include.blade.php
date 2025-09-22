<section class="position-relative p-md-0">
    <div class="container card-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="row gy-4">
                    <!-- Card item START -->
                    <div class="col-sm-6 p-md-3">
                        <div class="title-box-category">
                            <h3 class="parent-cate"><a href="" class="inner-title"><i
                                        class="fas fa-music fa-fw me-2"></i>{{ $section['featured']?->category->name }}</a>
                            </h3>
                        </div>
                        @if ($section['featured'])
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <a href="{{ route('post.detail', ['slug' => $section['featured']->slug]) }}"><img
                                            class="card-img" src="{{ $section['featured']->featured_image_url }}"
                                            alt="Card image"></a>
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="#" class="badge bg-danger"><i
                                                    class="fas fa-user-tie me-2 small fw-bold"></i>{{ $section['featured']->category->name }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title"><a
                                            href="{{ route('post.detail', ['slug' => $section['featured']->slug]) }}"
                                            class="btn-link text-reset fw-regular">{{ $section['featured']->title }}
                                        </a></h4>
                                    <p class="card-text">{{ $section['featured']->excerpt }}</p>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">{{ $section['featured']->comments->count() }}
                                                        <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            {{ $section['featured']->created_at->locale('vi')->diffForHumans() }}</li>
                                    </ul>
                                </div>
                            </div>
                        @endif
                        <!--Card items START-->
                        @foreach ($section['posts'] as $post)
                            <div class="card mb-1">
                                <div class="row g-3 card-body px-0 border-top">
                                    <h5><a href="{{ route('post.detail', ['slug' => $post->slug]) }}l"
                                            class="btn-link stretched-link text-reset fw-regular">
                                            {{ $post->title }}</a></h5>
                                    <div class="col-4">
                                        <a href="{{ route('post.detail', ['slug' => $post->slug]) }}"><img
                                                class="rounded-3" src="{{ $post->featured_image_url }}"
                                                alt=""></a>
                                    </div>
                                    <div class="col-8">
                                        <h6><a href="{{ route('post.detail', ['slug' => $post->slug]) }}"
                                                class="text-reset">{{ $post->excerpt }} </a></h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">
                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">{{ $post->comments->count() }} <a
                                                                href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">
                                                {{ $post->created_at->locale('vi')->diffForHumans() }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <!--Card items END-->
                    </div>
                    <!-- Card item START -->
                    <div class="col-sm-6 p-md-3">
                        <div class="title-box-category">
                            <h3 class="parent-cate"><a href="" class="inner-title"><i
                                        class="fa fa-film fa-fw me-2"></i>{{ $section['featured']?->category->name }}</a>
                            </h3>
                        </div>
                        @if ($section['featured'])
                            <div class="card ">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <a href="{{ route('post.detail', ['slug' => $section['featured']->slug]) }}"><img
                                            class="card-img" src="{{ $section['featured']->featured_image_url }}"
                                            alt="Card image"></a>
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="#" class="badge bg-danger"><i
                                                    class="fa fa-user-tie me-2 small fw-bold"></i>{{ $section['featured']->category->name }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title"><a
                                            href="{{ route('post.detail', ['slug' => $section['featured']->slug]) }}"
                                            class="btn-link text-reset fw-regular">{{ $section['featured']->title }}</a>
                                    </h4>
                                    <p class="card-text">{{ $section['featured']->excerpt }}</p>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">{{ $section['featured']->comments->count() }}
                                                        <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            {{ $section['featured']->created_at->locale('vi')->diffForHumans() }}</li>
                                    </ul>
                                </div>
                            </div>
                        @endif
                        <!--Card items START-->
                        @foreach ($section['posts'] as $post)
                            <div class="card mb-1">
                                <div class="row g-3 card-body px-0 border-top">
                                    <h5><a href="{{ route('post.detail', ['slug' => $post->slug]) }}"
                                            class="btn-link stretched-link text-reset fw-regular">
                                            {{ $post->title }}</a></h5>
                                    <div class="col-4">
                                        <a href="{{ route('post.detail', ['slug' => $post->slug]) }}"><img
                                                class="rounded-3" src="{{ $post->featured_image_url }}"
                                                alt=""></a>
                                    </div>
                                    <div class="col-8">
                                        <h6><a href="{{ route('post.detail', ['slug' => $post->slug]) }}"
                                                class="text-reset">{{ $post->excerpt }} </a></h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">
                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">{{ $post->comments->count() }}
                                                            <a href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">
                                                {{ $post->created_at->locale('vi')->diffForHumans() }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <!--Card items END-->
                    </div>
                    <!-- Card item END -->
                </div>

            </div>

        </div>
    </div>
</section>
