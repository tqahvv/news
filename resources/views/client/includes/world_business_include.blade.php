<section class="position-relative p-md-0">
    <div class="container card-body">
        <div class="row">
            <div class="col-lg-9">
                <div class="row gy-4">
                    <!-- Card item START -->
                    <div class="col-sm-6 p-md-3">
                        <div class="title-box-category">
                            <h3 class="parent-cate"><a href="" class="inner-title"><i
                                        class="fas fa-user-tie fa-fw me-2"></i>{{ $section['featured']?->category->name }}</a>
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
                                    <h4 class="card-title">
                                        <a href="{{ route('post.detail', ['slug' => $section['featured']->slug]) }}"
                                            class="btn-link text-reset fw-regular">{{ $section['featured']->title }}
                                        </a>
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
                                            {{ $section['featured']->created_at->locale('vi')->diffForHumans() }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @endif
                        <!--Card items START-->
                        @foreach ($section['posts'] as $world)
                            <div class="card mb-1">
                                <div class="row g-3 card-body px-0 border-top">
                                    <h5><a href="{{ route('post.detail', ['slug' => $world->slug]) }}"
                                            class="btn-link stretched-link text-reset fw-regular">
                                            {{ $world->title }}</a></h5>
                                    <div class="col-4">
                                        <img class="rounded-3" src="{{ $world->featured_image_url }}" alt="">
                                    </div>
                                    <div class="col-8">
                                        <h6><a href="{{ route('post.detail', ['slug' => $world->slug]) }}"
                                                class="text-reset">{{ $world->excerpt }}</a>
                                        </h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">
                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">{{ $world->comments->count() }} <a
                                                                href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">
                                                {{ $world->created_at->locale('vi')->diffForHumans() }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- Card item END -->
                    <!-- Card item START -->
                    <div class="col-sm-6 card-body border-right p-md-3">
                        <div class="title-box-category">
                            <h3 class="parent-cate"><a href="" class="inner-title"><i
                                        class="fa fa-user-tie fa-fw me-2"></i>{{ $console['featured']?->category->name }}</a>
                            </h3>
                        </div>
                        @if ($console['featured'])
                            <div class="card ">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <a href="{{ route('post.detail', ['slug' => $console['featured']->slug]) }}"><img
                                            class="card-img" src="{{ $console['featured']->featured_image_url }}"
                                            alt="Card image"></a>
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="#" class="badge bg-danger"><i
                                                    class="fa fa-user-tie me-2 small fw-bold"></i>{{ $console['featured']->category->name }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title"><a
                                            href="{{ route('post.detail', ['slug' => $console['featured']->slug]) }}"
                                            class="btn-link text-reset fw-regular">{{ $console['featured']->title }}</a>
                                    </h4>
                                    <p class="card-text">{{ $console['featured']->excerpt }}</p>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">{{ $console['featured']->comments->count() }}
                                                        <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            {{ $console['featured']->created_at->locale('vi')->diffForHumans() }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @endif
                        <!--Card items START-->
                        @foreach ($console['posts'] as $busi)
                            <div class="card mb-1">
                                <div class="row g-3 card-body px-0 border-top">
                                    <h5><a href="{{ route('post.detail', ['slug' => $busi->slug]) }}"
                                            class="btn-link stretched-link text-reset fw-regular">
                                            {{ $busi->title }}</a></h5>
                                    <div class="col-4">
                                        <a href="{{ route('post.detail', ['slug' => $busi->slug]) }}"><img
                                                class="rounded-3" src="{{ $busi->featured_image_url }}"
                                                alt=""></a>
                                    </div>
                                    <div class="col-8">
                                        <h6><a href="{{ route('post.detail', ['slug' => $busi->slug]) }}"
                                                class="text-reset">{{ $busi->excerpt }}c</a>
                                        </h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">
                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">{{ $busi->comments->count() }} <a
                                                                href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">
                                                {{ $busi->created_at->locale('vi')->diffForHumans() }}</li>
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
            <!-- Sidebar START -->
            <div class="col-lg-3 mt-5 mt-lg-0 pt-3">
                <!-- Social widget START -->
                <div class="title-box-category">
                    <h4 class="parent-cate"><a href="" class="inner-title"><i
                                class="fa fa-globe-asia fa-fw me-2"></i>Mạng xã hội</a></h4>
                </div>
                <div class="row g-2">
                    <ul class="nav text-white-force justify-content-between">
                        <li class="nav-item">
                            <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-facebook" href="#">
                                <i class="fab fa-facebook align-middle"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-twitter" href="#">
                                <i class="fab fa-twitter align-middle"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-instagram-gradient"
                                href="#">
                                <i class="fab fa-instagram align-middle"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-youtube" href="#">
                                <i class="fab fa-youtube align-middle"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-tiktok" href="#">
                                <i class="fab fa-tiktok align-middle"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
