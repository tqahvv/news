<section class="position-relative">
    <div class="container card-body">
        <div class="row">
            <!--Main Post START-->
            <div class="col-lg-8 border-right">
                <!--Title-->
                <div class="title-box-category">
                    <h3 class="parent-cate"> <a href="#" class="inner-title"><i
                                class="fas fa-grin-squint fa-fw me-2"></i>{{ $section['featured']?->category->name }}</a>
                    </h3>
                    <div class="d-none d-sm-inline-block">
                        @foreach ($section['subCategories'] as $category)
                            <span class="sub-cate"> <a href="#" class="nav-link">{{ $category->name }}</a> </span>
                        @endforeach
                    </div>
                </div>
                @if ($section['featured'])
                    <div class="row gy-4 mb-3">
                        <div class="col-sm-7">
                            <div class="card">
                                <div class="position-relative">
                                    <a href="{{ route('post.detail', ['slug' => $console['featured']->slug]) }}"><img
                                            class="card-img" src="{{ $console['featured']->featured_image_url }}"
                                            alt="Card image"></a>
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="#" class="badge bg-danger"><i
                                                    class="fas fa-circle me-2 small fw-bold"></i>{{ $console['featured']->category->name }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-5">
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
                                                <span class="ms-3">{{ $console['featured']->comments->count() }} <a
                                                        href="#" class="stretched-link text-reset btn-link">Bình
                                                        luận</a></span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        {{ $console['featured']->created_at->locale('vi')->diffForHumans() }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
                <!-- Card item START -->
                <div class="col-sm-12">
                    <div class="row gy-3 card-body px-0 border-bottom pt-2">
                        <!-- Card item-->
                        @foreach ($section['posts'] as $sport)
                            <div class="col-sm-4 p-10">
                                <div class="card">
                                    <!-- Card img -->
                                    <div class="position-relative">
                                        <a href="{{ route('post.detail', ['slug' => $sport->slug]) }}"><img
                                                class="rounded-3" src="{{ $sport->featured_image_url }}"
                                                alt="Card image"></a>
                                    </div>
                                    <div class="card-body px-0 pt-3">
                                        <h5 class="card-title"><a
                                                href="{{ route('post.detail', ['slug' => $sport->slug]) }}"
                                                class="btn-link text-reset fw-regular">{{ $sport->title }}</a></h5>
                                        <h6 class="card-text">{{ $sport->excerpt }}</h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">
                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">{{ $sport->comments->count() }} <a
                                                                href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">
                                                {{ $sport->created_at->locale('vi')->diffForHumans() }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <!-- end item-->
                    </div>
                </div>
                <!-- Card item END -->
                <!-- Card item START -->
                {{-- <div class="col-sm-12">
                    <div class="row pt-2">
                        <!-- Card item-->
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single.html"
                                            class="btn-link text-reset fw-regular">Lý do
                                            'Squid Game' gây sốt</a></h5>
                                    <h6 class="card-text">Đạo diễn Hwang Dong Hyuk dành 13 năm lên ý tưởng và hoàn
                                        thành "Squid Game", mất sáu tháng để viết kịch bản cho riêng hai tập đầu.</h6>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <span class="ms-3"><a href="#" class="btn-link"><i
                                                                class="far fa-comment-alt me-1"></i>
                                                            5</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">1 ngày trước</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- end item-->
                        <!-- Card item-->
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single.html"
                                            class="btn-link text-reset fw-regular">'Vị' đoạt
                                            giải quốc tế, bị cấm trong nước</a></h5>
                                    <h6 class="card-text">"Vị" thắng Phim hay nhất, hạng mục Đạo diễn mới quốc tế ở
                                        Liên hoan phim Đài Bắc, sau khi bị cấm trong nước.</h6>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <span class="ms-3"><a href="#" class="btn-link"><i
                                                                class="far fa-comment-alt me-1"></i>
                                                            5</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">1 ngày trước</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- end item-->
                        <!-- Card item-->
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single.html"
                                            class="btn-link text-reset fw-regular">Á hậu
                                            Thanh Tú sắp sinh con thứ hai</a></h5>
                                    <h6 class="card-text">Ngô Thanh Thanh Tú - Á hậu 1 Hoa hậu Việt Nam 2016 - đang ở
                                        giai đoạn cuối thai kỳ con thứ hai.</h6>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <span class="ms-3"><a href="#" class="btn-link"><i
                                                                class="far fa-comment-alt me-1"></i>5</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">1 ngày trước</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- end item-->
                        <!-- Card item-->
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single.html"
                                            class="btn-link text-reset fw-regular">Người mẫu
                                            21 tuổi đăng quang Miss Universe Ấn Độ</a></h5>
                                    <h6 class="card-text">Diễn viên - người mẫu Harnaaz Kaur Sandhu, 21 tuổi - đăng
                                        quang Hoa hậu Hoàn vũ Ấn Độ 2021. </h6>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <span class="ms-3"><a href="#" class="btn-link"><i
                                                                class="far fa-comment-alt me-1"></i>5</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">1 ngày trước</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- end item-->
                    </div>
                </div> --}}
                <!-- Card item END -->
            </div>
            <!--Main Post END-->
            <!-- Sidebar START -->
            <div class="col-lg-4 mt-5 mt-lg-0">
                <div class="title-box-category">
                    <h3 class="parent-cate"> <a href="category-lifestyle.html" class="inner-title"><i
                                class="fa fa-heart"
                                aria-hidden="true"></i>{{ $console['featured']?->category->name }}</a></h3>
                    <div class="d-none d-sm-inline-block">
                        @foreach ($console['subCategories'] as $category)
                            <span class="sub-cate"> <a href="#" class="nav-link">{{ $category->name }}</a>
                            </span>
                        @endforeach
                    </div>
                </div>
                <!--Card items START-->
                <!-- Card item-->
                @if ($console['featured'])
                    <div class="col-sm-12">
                        <div class="card">
                            <!-- Card img -->
                            <div class="position-relative">
                                <a href="{{ route('post.detail', ['slug' => $console['featured']->slug]) }}"><img
                                        class="rounded-3" src="{{ $console['featured']->featured_image_url }}"
                                        alt="Card image"></a>
                            </div>
                            <div class="card-body px-0 pt-3">
                                <h5 class="card-title"><a
                                        href="{{ route('post.detail', ['slug' => $console['featured']->slug]) }}"
                                        class="btn-link text-reset fw-regular">{{ $console['featured']->title }}</a>
                                </h5>
                                <h6 class="card-text">{{ $console['featured']->excerpt }}</h6>
                                <!-- Card info -->
                                <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                    <li class="nav-item">
                                        <div class="nav-link">
                                            <div class="d-flex align-items-center position-relative">
                                                <i class="far fa-comment-alt"></i>
                                                <span class="ms-3">{{ $console['featured']->comments->count() }} <a
                                                        href="#" class="stretched-link text-reset btn-link">Bình
                                                        luận</a></span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        {{ $console['featured']->created_at->locale('vi')->diffForHumans() }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
                <!-- end item-->
                @foreach ($console['posts'] as $health)
                    <div class="card mb-1">
                        <div class="row g-3 card-body px-0 border-bottom">
                            <h5><a href="{{ route('post.detail', ['slug' => $health->slug]) }}"
                                    class="btn-link stretched-link text-reset fw-regular">
                                    {{ $health->title }}</a></h5>
                            <div class="col-4">
                                <a href="{{ route('post.detail', ['slug' => $health->slug]) }}"><img
                                        class="rounded-3" src="{{ $health->featured_image_url }}"
                                        alt=""></a>
                            </div>
                            <div class="col-8">
                                <h6><a href="{{ route('post.detail', ['slug' => $health->slug]) }}"
                                        class="text-reset">{{ $health->excerpt }}</a></h6>
                                <!-- Card info -->
                                <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                    <li class="nav-item">
                                        <div class="nav-link">
                                            <div class="d-flex align-items-center position-relative">
                                                <i class="far fa-comment-alt"></i>
                                                <span class="ms-3">{{ $health->comments->count() }} <a
                                                        href="#" class="stretched-link text-reset btn-link">Bình
                                                        luận</a></span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="nav-item">{{ $health->created_at->locale('vi')->diffForHumans() }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
                <!--Card items END-->
            </div>
        </div>
    </div>
</section>
