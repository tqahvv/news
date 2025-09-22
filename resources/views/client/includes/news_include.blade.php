<section class="position-relative">
    <div class="container" data-sticky-container>
        <div class="row">
            <div class="col-lg-12">
                <!-- Title -->
                <div class="title-box-category">
                    <h3 class="parent-cate">
                        <a href="#" class="inner-title"> <i
                                class="far fa-futbol fa-fw me-2"></i>{{ $section['featured']?->category->name }}</a>
                    </h3>
                    <div class="d-none d-sm-inline-block">
                        @foreach ($section['subCategories'] as $category)
                            <span class="sub-cate">
                                <a href="#" class="nav-link">{{ $category->name }}</a>
                            </span>
                        @endforeach
                    </div>
                </div>
                <div class="row gy-4 card-body px-0">
                    <!-- Card item START -->
                    @if ($section['featured'])
                        <div class="col-sm-6">
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <a href="{{ route('post.detail', ['slug' => $section['featured']->slug]) }}">
                                        <img class="card-img" src="{{ $section['featured']->featured_image_url }}"
                                            alt="Card image">
                                    </a>
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="{{ route('post.detail', ['slug' => $section['featured']->slug]) }}"
                                                class="badge bg-danger"><i
                                                    class="far fa-futbol me-2 small fw-bold"></i>{{ $section['featured']->category->name }}</a>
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
                        </div>
                    @endif
                    <!-- Card item END -->

                    <div class="col-sm-6">
                        <!-- Card item START -->
                        @foreach ($section['posts'] as $new)
                            <div class="card mb-1">
                                <div class="row g-3 card-body px-0 border-bottom">
                                    <h5><a href="{{ route('post.detail', ['slug' => $new->slug]) }}"
                                            class="btn-link stretched-link text-reset fw-regular">{{ $new->title }}</a>
                                    </h5>
                                    <div class="col-4">
                                        <a href="{{ route('post.detail', ['slug' => $new->slug]) }}">
                                            <img class="rounded-3" src="{{ $new->featured_image_url }}" alt="">
                                        </a>
                                    </div>
                                    <div class="col-8">

                                        <h6><a href="{{ route('post.detail', ['slug' => $new->slug]) }}"
                                                class="text-reset">{{ $new->excerpt }}</a>
                                        </h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">

                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">{{ $new->comments->count() }} <a
                                                                href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">{{ $new->created_at->locale('vi')->diffForHumans() }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
