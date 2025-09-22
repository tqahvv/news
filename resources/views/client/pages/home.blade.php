@extends('layouts.client')

@section('title', 'Trang chủ')
@section('content')
    {{-- <section class="pt-4 pb-0 card-grid">
        <div class="container">
            <div class="row g-4">
                <!-- Slider START -->
                <div class="col-lg-6">
                    <div class="tiny-slider arrow-hover arrow-blur arrow-round rounded-3">
                        <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="0"
                            data-arrow="true" data-dots="false" data-items="1" data-autoplaytime="3000" data-speed="1000">
                            <!-- Slide 1 -->
                            <div class="card card-overlay-bottom card-bg-scale h-400 h-lg-560 rounded-0"
                                style="background-image:url(https://i1-giaitri.vnecdn.net/2021/10/10/giang-my-4225-1633848082.jpg?w=680&h=0&q=100&dpr=1&fit=crop&s=xY0qFI1O4yiWsPjKlxt2pQ); background-position: center left; background-size: cover;">
                                <!-- Card Image overlay -->
                                <div class="card-img-overlay d-flex flex-column p-3 p-sm-3">
                                    <!-- Card overlay Top -->
                                    <div class="w-100 mb-auto d-flex justify-content-end">
                                        <div class="text-end ms-auto">
                                            <!-- Card format icon -->
                                            <div class="icon-md bg-primary-soft bg-blur text-white rounded-circle"
                                                title="This post has video"><i class="fas fa-video"></i></div>
                                        </div>
                                    </div>
                                    <!-- Card overlay Bottom  -->
                                    <div class="w-100 mt-auto">
                                        <div class="col">
                                            <!-- Card category -->
                                            <a href="#" class="badge bg-danger mb-2"><i
                                                    class="fas fa-star me-2 small fw-bold"></i>Star</a>
                                            <!-- Card title -->
                                            <h2 class="text-white display-7"><a href="post-single-4.html"
                                                    class="btn-link text-reset stretched-link fw-normal">Giáng My du lịch
                                                    Cần Giờ</a></h2>
                                            <p class="slider-post-decs">Hoa hậu Giáng My cùng bạn bè xuống Cần Giờ hái xoài,
                                                thưởng thức hải sản... dịp cuối tuần. </p>
                                            <!-- Card info -->
                                            <ul
                                                class="nav nav-divider text-white-force align-items-center d-sm-inline-block">
                                                <li class="nav-item">
                                                    <div class="nav-link">
                                                        <div class="d-flex align-items-center text-white position-relative">
                                                            <i class="far fa-comment-alt"></i>
                                                            <span class="ms-3">1 <a href="#"
                                                                    class="stretched-link text-reset btn-link">Bình
                                                                    luận</a></span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="nav-item">26, Th9, 2021</li>
                                                <li class="nav-item">3 phút trước</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Slide 2 -->
                            <div class="card card-overlay-bottom card-bg-scale h-400 h-lg-560 rounded-0"
                                style="background-image:url(https://i1-giaitri.vnecdn.net/2021/10/09/JNR-2-Insta-Jang-Nara-1-3368-1633765085.jpg?w=680&h=0&q=100&dpr=1&fit=crop&s=XNS10Icwb2V80EKP_jzExA); background-position: center left; background-size: cover;">
                                <!-- Card Image overlay -->
                                <div class="card-img-overlay d-flex align-items-center p-3 p-sm-3">
                                    <div class="w-100 mt-auto">
                                        <div class="col">
                                            <!-- Card category -->
                                            <a href="#" class="badge bg-danger mb-2"><i
                                                    class="fas fa-star me-2 small fw-bold"></i>Star</a>
                                            <!-- Card title -->
                                            <h2 class="text-white display-7"><a href="post-single-4.html"
                                                    class="btn-link text-reset stretched-link fw-normal">Jang Nara bị giục
                                                    lấy chồng</a></h2>
                                            <p class="slider-post-decs">Khi anh trai Jang Nara kết hôn, bố diễn viên trả lời
                                                phỏng vấn mong con gái 40 tuổi sớm cưới để ông yên tâm.</p>
                                            <!-- Card info -->
                                            <ul
                                                class="nav nav-divider text-white-force align-items-center d-sm-inline-block">
                                                <li class="nav-item">
                                                    <div class="nav-link">
                                                        <div class="d-flex align-items-center text-white position-relative">
                                                            <i class="far fa-comment-alt"></i>
                                                            <span class="ms-3"> 10 <a href="#"
                                                                    class="stretched-link text-reset btn-link">Bình
                                                                    luận</a></span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="nav-item">15, Th10, 2021</li>
                                                <li class="nav-item">5 phút trước</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Slider END -->
                <!-- Right small cards -->
                <div class="col-lg-6">
                    <div class="row g-4">
                        <!-- Card item START -->
                        <div class="col-md-6">
                            <div class="card card-overlay-bottom card-grid-sm card-bg-scale"
                                style="background-image:url(https://media-cdn.laodong.vn/storage/newsportal/2021/9/2/949228/Ronaldo-Mu1-02.jpg); background-position: center left; background-size: cover;">
                                <!-- Card Image -->
                                <!-- Card Image overlay -->
                                <div class="card-img-overlay d-flex align-items-center p-3 p-sm-3">
                                    <div class="w-100 mt-auto">
                                        <!-- Card category -->
                                        <a href="#" class="badge bg-danger"><i
                                                class="far fa-futbol me-2 small fw-bold"></i>Thể thao</a>
                                        <!-- Card title -->
                                        <h4 class="text-white display-8"><a href="post-single-4.html"
                                                class="btn-link stretched-link text-reset">Thông tin thể thao mới nhất</a>
                                        </h4>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider text-white-force align-items-center d-sm-inline-block">
                                            <li class="nav-item position-relative">
                                                <i class="far fa-comment-alt"></i>
                                                <span class="ms-3"> 10 <a href="#"
                                                        class="stretched-link text-reset btn-link">Bình luận</a>
                                                </span>
                                            </li>
                                            <li class="nav-item">1 ngày trước</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                        <!-- Card item START -->
                        <div class="col-md-6">
                            <div class="card card-overlay-bottom card-grid-sm card-bg-scale"
                                style="background-image:url(https://media.vov.vn/sites/default/files/styles/large/public/2021-07/Nguyen%20Xuan%20Phuc.jpeg); background-position: center left; background-size: cover;">
                                <!-- Card Image overlay -->
                                <div class="card-img-overlay d-flex align-items-center p-3 p-sm-3">
                                    <div class="w-100 mt-auto">
                                        <!-- Card category -->
                                        <a href="#" class="badge bg-danger mb-2"><i
                                                class="fas fa-user-tie me-2 small fw-bold"></i>Chính
                                            khách</a>
                                        <!-- Card title -->
                                        <h4 class="text-white display-8"><a href="post-single-4.html"
                                                class="btn-link stretched-link text-reset">Thông tin về các chính khách
                                                trong nước và quốc
                                                tế</a></h4>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider text-white-force align-items-center d-sm-inline-block">
                                            <li class="nav-item position-relative">
                                                <i class="far fa-comment-alt"></i>
                                                <span class="ms-3"> 10 <a href="#"
                                                        class="stretched-link text-reset btn-link">Bình luận</a>
                                                </span>
                                            </li>
                                            <li class="nav-item">1 ngày trước</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                        <!-- Card item START -->
                        <div class="col-md-6">
                            <div class="card card-overlay-bottom card-grid-sm card-bg-scale"
                                style="background-image:url(https://image.thanhnien.vn/1200x630/Uploaded/2021/dagtba/%E1%BA%A2nh%20h%C3%A0ng%20gi%E1%BA%A3/97f70acd-65d9-4e48-8b9d-d80d37cda95f_pcjp_miqj.jpeg); background-position: center left; background-size: cover;">
                                <!-- Card Image overlay -->
                                <div class="card-img-overlay d-flex align-items-center p-3 p-sm-3">
                                    <div class="w-100 mt-auto">
                                        <!-- Card category -->
                                        <a href="#" class="badge bg-primary mb-2"><i
                                                class="fas fa-user-tie me-2 small fw-bold"></i>Doanh
                                            nhân</a>
                                        <!-- Card title -->
                                        <h4 class="text-white display-8"><a href="post-single-4.html"
                                                class="btn-link stretched-link text-reset">Thông tin về kinh tế và doanh
                                                nhân</a></h4>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider text-white-force align-items-center d-sm-inline-block">
                                            <li class="nav-item position-relative">
                                                <i class="far fa-comment-alt"></i>
                                                <span class="ms-3"> 10 <a href="#"
                                                        class="stretched-link text-reset btn-link">Bình luận</a>
                                                </span>
                                            </li>
                                            <li class="nav-item">1 ngày trước</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                        <!-- Card item START -->
                        <div class="col-md-6">
                            <div class="card card-overlay-bottom card-grid-sm card-bg-scale"
                                style="background-image:url(https://yt3.ggpht.com/ytc/AAUvwniNNRXsKcsAunIOF31uQCGXMaxGrK5m3Kjj_T9cMg=s900-c-k-c0x00ffffff-no-rj); background-position: center left; background-size: cover;">
                                <!-- Card Image overlay -->
                                <div class="card-img-overlay d-flex align-items-center p-3 p-sm-3">
                                    <div class="w-100 mt-auto">
                                        <!-- Card category -->
                                        <a href="#" class="badge bg-info mb-2"><i
                                                class="fas fa-circle me-2 small fw-bold"></i>Showbiz</a>
                                        <!-- Card title -->
                                        <h4 class="text-white display-8"><a href="post-single-4.html"
                                                class="btn-link stretched-link text-reset">Thông tin về giải trí trong nước
                                                và quốc tế</a>
                                        </h4>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider text-white-force align-items-center d-sm-inline-block">
                                            <li class="nav-item position-relative">
                                                <i class="far fa-comment-alt"></i>
                                                <span class="ms-3"> 10 <a href="#"
                                                        class="stretched-link text-reset btn-link">Bình luận</a>
                                                </span>
                                            </li>
                                            <li class="nav-item">1 ngày trước</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    @include('client.includes.news_include', ['section' => $news])
    <!-- SPORTS END -->

    <div class="container">
        <div class="border-primary border-2 opacity-1"></div>
    </div>

    <!-- Items Social Network START-->
    @include('client.includes.world_business_include', ['section' => $worlds, 'console' => $business])
    <!-- Items Social Network END-->

    <div class="container">
        <div class="border-bottom border-primary border-2 opacity-1"></div>
    </div>
    <!-- ENTERTAIMENT START-->
    @include('client.includes.sport_health_include', ['section' => $sports, 'console' => $healths])
    <!-- ENTERTAIMENT END-->

    <div class="container">
        <div class="border-bottom border-primary border-2 opacity-1"></div>
    </div>

    @include('client.includes.entertainment_law_include', ['section' => $entertainments])

    <div class="container">
        <div class="border-bottom border-primary border-2 opacity-1"></div>
    </div>

    {{-- <section class="position-relative">
        <div class="container" data-sticky-container>
            <div class="row">
                <!-- Main Post START -->
                <div class="col-lg-9">
                    <!-- Entertainment START -->
                    <div class="title-box-category">
                        <h3 class="parent-cate"> <a href="categorys-travel.html" class="inner-title"><i
                                    class="fas fa-suitcase-rolling" aria-hidden="true"></i>
                                Du lịch</a></h3>
                        <div class="d-none d-sm-inline-block">
                            <span class="sub-cate"> <a href="#" class="nav-link">Điểm đến</a> </span>
                            <span class="sub-cate"> <a href="#" class="nav-link">Dấu chân</a> </span>
                            <span class="sub-cate"> <a href="#" class="nav-link">Tư vấn</a> </span>
                            <span class="sub-cate"> <a href="#" class="nav-link">Safe Go</a> </span>
                            <span class="sub-cate"> <a href="#" class="nav-link">Ảnh</a> </span>
                            <span class="sub-cate"> <a href="#" class="nav-link">Ăn và Chơi</a> </span>
                        </div>
                    </div>
                    <div class="row gy-4 card-body px-0">
                        <!-- Card item START -->
                        <div class="col-sm-6">
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/du-lich/du-lich-1.jpg" alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <!-- Card category -->
                                            <a href="#" class="badge bg-danger"><i
                                                    class="fas fa-plane-departure me-2 small fw-bold"></i>Travel</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title"><a href="post-single.html"
                                            class="btn-link text-reset fw-regular">Một tháng
                                            tận hưởng mùa vàng Cao Bằng</a></h4>
                                    <p class="card-text">Blogger Hà Cương dành thời gian một tháng qua ghi lại vẻ đẹp mùa
                                        lúa chín Cao Bằng, từ thung lũng Phong Nậm cho đến ruộng bậc thang ở Hưng Đạo.</p>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">5 <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">1 ngày trước</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->


                        <div class="col-sm-6">
                            <!-- Card item START -->
                            <div class="card mb-1">
                                <div class="row g-3 card-body px-0 border-bottom">
                                    <h5><a href="post-single-5.html"
                                            class="btn-link stretched-link text-reset fw-regular">Nhiều khách
                                            Hà Nội đi nghỉ dưỡng ngoại tỉnh</a></h5>
                                    <div class="col-4">
                                        <img class="rounded-3" src="assets/images/du-lich/du-lich-2.jpg" alt="">
                                    </div>
                                    <div class="col-8">

                                        <h6><a href="post-single-5.html" class="text-reset">Sau khi mở đón khách ngoại
                                                tỉnh, nhiều khu
                                                nghỉ dưỡng ở Hoà Bình kín phòng vào cuối tuần, thậm chí có cả booking tới
                                                cuối năm, đa phần
                                                khách từ Hà Nội.</a></h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">

                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">5 <a href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">5 phút trước</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->
                            <!-- Card item START -->
                            <div class="card mb-1">
                                <div class="row g-3 card-body px-0 border-bottom">
                                    <h5><a href="post-single-5.html"
                                            class="btn-link stretched-link text-reset fw-regular">
                                            Cụ ông 81 tuổi leo gần 300 ngọn núi</a></h5>
                                    <div class="col-4">
                                        <img class="rounded-3" src="assets/images/du-lich/du-lich-3.jpg" alt="">
                                    </div>
                                    <div class="col-8">

                                        <h6><a href="post-single-5.html" class="text-reset">SCOTLAND - Sau khi vợ phải ở
                                                bệnh viện 24/24
                                                với người chăm sóc riêng, ông Gardner suy sụp tinh thần và tự đặt thách thức
                                                leo hết núi ở
                                                Scotland.
                                            </a></h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">

                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">5 <a href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">5 phút trước</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->
                            <!-- Card item START -->
                            <div class="card mb-1">
                                <div class="row g-3">
                                    <h5><a href="post-single-5.html"
                                            class="btn-link stretched-link text-reset fw-regular">
                                            Làm gì khi đến sân bay và phát hiện đã trễ chuyến?</a></h5>
                                    <div class="col-4">
                                        <img class="rounded-3" src="assets/images/du-lich/du-lich-4.jpg" alt="">
                                    </div>
                                    <div class="col-8">

                                        <h6><a href="post-single-5.html" class="text-reset">Đến sân bay sau cuộc gọi
                                                cuối cùng, quầy làm
                                                thủ tục đóng, bạn hãy chạy thật nhanh đến cổng lên máy bay.</a></h6>
                                        <!-- Card info -->
                                        <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">

                                                        <i class="far fa-comment-alt"></i>
                                                        <span class="ms-3">5 <a href="#"
                                                                class="stretched-link text-reset btn-link">Bình
                                                                luận</a></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">5 phút trước</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->
                        </div>

                        <!-- Card item END -->
                    </div>
                    <!-- Entertainment END -->

                    <!-- Podcast slide START -->
                    <div class="row">
                        <div class="col-12 my-3">
                            <div class="title-box-category">
                                <h3 class="parent-cate"> <a href="categorys-talks.html" class="inner-title"><i
                                            class="fas fa-utensils fa-fw me-2" aria-hidden="true"></i>Ẩm thực</a></h3>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="tiny-slider arrow-blur arrow-hover arrow-round rounded-3">
                                <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true"
                                    data-gutter="24" data-arrow="true" data-dots="false" data-loop="true"
                                    data-items-xl="3" data-items-lg="2" data-items-md="2" data-items-sm="1"
                                    data-items-xs="1" data-autoplaytime="4000" data-speed="1000">
                                    <!-- Card item START -->
                                    <div>
                                        <div class="card card-fold bg-light">
                                            <div class="card-body p-4">
                                                <ul
                                                    class="nav nav-divider align-items-center d-none d-sm-inline-block small mb-2">
                                                    <li class="nav-item"><i class="far fa-comment-alt me-2"></i>5 Bình
                                                        luận</li>
                                                    <li class="nav-item">với <a href="#">Chef Dzũng</a> </li>
                                                </ul>
                                                <h4 class="card-title"><a href="post-single-6.html"
                                                        class="stretched-link text-reset">Sườn xào
                                                        chua ngọt khác với thường ngày</a></h4>
                                                <p class="m-0">Làm món sườn xào tại nhà cùng với đầu bếp khách sạn 5
                                                    sao</p>
                                            </div>
                                            <img src="assets/images/Foods/cach-lam-suon-xao-chua-ngot.jpg"
                                                class="card-img-bottom" alt="Card image">
                                        </div>
                                    </div>
                                    <!-- Card item END -->
                                    <!-- Card item START -->
                                    <div>
                                        <div class="card card-fold bg-light">
                                            <div class="card-body p-4">
                                                <ul
                                                    class="nav nav-divider align-items-center d-none d-sm-inline-block small mb-2">
                                                    <li class="nav-item"><i class="far fa-comment-alt me-2"></i>5 Bình
                                                        luận</li>
                                                    <li class="nav-item">với <a href="#">Chef Dzũng</a> </li>
                                                </ul>
                                                <h4 class="card-title"><a href="post-single-6.html"
                                                        class="stretched-link text-reset">Sườn xào
                                                        chua ngọt khác với thường ngày</a></h4>
                                                <p class="m-0">Làm món sườn xào tại nhà cùng với đầu bếp khách sạn 5
                                                    sao</p>
                                            </div>
                                            <img src="assets/images/Foods/cach-lam-suon-xao-chua-ngot.jpg"
                                                class="card-img-bottom" alt="Card image">
                                        </div>
                                    </div>
                                    <!-- Card item END -->
                                    <!-- Card item START -->
                                    <div>
                                        <div class="card card-fold bg-light">
                                            <div class="card-body p-4">
                                                <ul
                                                    class="nav nav-divider align-items-center d-none d-sm-inline-block small mb-2">
                                                    <li class="nav-item"><i class="far fa-comment-alt me-2"></i>5 Bình
                                                        luận</li>
                                                    <li class="nav-item">với <a href="#">Chef Dzũng</a> </li>
                                                </ul>
                                                <h4 class="card-title"><a href="post-single-6.html"
                                                        class="stretched-link text-reset">Sườn xào
                                                        chua ngọt khác với thường ngày</a></h4>
                                                <p class="m-0">Làm món sườn xào tại nhà cùng với đầu bếp khách sạn 5
                                                    sao</p>
                                            </div>
                                            <img src="assets/images/Foods/cach-lam-suon-xao-chua-ngot.jpg"
                                                class="card-img-bottom" alt="Card image">
                                        </div>
                                    </div>
                                    <!-- Card item END -->
                                    <!-- Card item START -->
                                    <div>
                                        <div class="card card-fold bg-light">
                                            <div class="card-body p-4">
                                                <ul
                                                    class="nav nav-divider align-items-center d-none d-sm-inline-block small mb-2">
                                                    <li class="nav-item"><i class="far fa-comment-alt me-2"></i>5 Bình
                                                        luận</li>
                                                    <li class="nav-item">với <a href="#">Chef Dzũng</a> </li>
                                                </ul>
                                                <h4 class="card-title"><a href="post-single-6.html"
                                                        class="stretched-link text-reset">Sườn xào
                                                        chua ngọt khác với thường ngày</a></h4>
                                                <p class="m-0">Làm món sườn xào tại nhà cùng với đầu bếp khách sạn 5
                                                    sao</p>
                                            </div>
                                            <img src="assets/images/Foods/cach-lam-suon-xao-chua-ngot.jpg"
                                                class="card-img-bottom" alt="Card image">
                                        </div>
                                    </div>
                                    <!-- Card item END -->
                                    <!-- Card item START -->
                                    <div>
                                        <div class="card card-fold bg-light">
                                            <div class="card-body p-4">
                                                <ul
                                                    class="nav nav-divider align-items-center d-none d-sm-inline-block small mb-2">
                                                    <li class="nav-item"><i class="far fa-comment-alt me-2"></i>5 Bình
                                                        luận</li>
                                                    <li class="nav-item">với <a href="#">Chef Dzũng</a> </li>
                                                </ul>
                                                <h4 class="card-title"><a href="post-single-6.html"
                                                        class="stretched-link text-reset">Sườn xào
                                                        chua ngọt khác với thường ngày</a></h4>
                                                <p class="m-0">Làm món sườn xào tại nhà cùng với đầu bếp khách sạn 5
                                                    sao</p>
                                            </div>
                                            <img src="assets/images/Foods/cach-lam-suon-xao-chua-ngot.jpg"
                                                class="card-img-bottom" alt="Card image">
                                        </div>
                                    </div>
                                    <!-- Card item END -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Podcast slide END -->
                </div>
                <!-- Main Post END -->

                <!-- Sidebar 2 START -->
                <div class="col-lg-3 mt-5 mt-lg-0">
                    <div data-sticky data-margin-top="80" data-sticky-for="767">
                        <div>
                            <div class="title-box-category">
                                <h3 class="parent-cate">
                                    <a href="tag.html" class="inner-title"></i># Trending Tag</a>
                                </h3>
                            </div>
                            <ul class="list-inline">
                                <li class="list-inline-item"><a href="#" class="btn btn-sm btn-primary-soft">Du
                                        lịch</a></li>
                                <li class="list-inline-item"><a href="#" class="btn btn-sm btn-warning-soft">Doanh
                                        nghiệp</a></li>
                                <li class="list-inline-item"><a href="#" class="btn btn-sm btn-success-soft">Công
                                        nghệ</a></li>
                                <li class="list-inline-item"><a href="#" class="btn btn-sm btn-danger-soft">Thể
                                        thao</a></li>
                                <li class="list-inline-item"><a href="#" class="btn btn-sm btn-info-soft">Đời
                                        sống</a></li>
                                <li class="list-inline-item"><a href="#"
                                        class="btn btn-sm btn-primary-soft">Vaccine</a></li>
                                <li class="list-inline-item"><a href="#" class="btn btn-sm btn-warning-soft">Giải
                                        trí</a></li>
                                <li class="list-inline-item"><a href="#"
                                        class="btn btn-sm btn-success-soft">Video</a></li>
                                <li class="list-inline-item"><a href="#"
                                        class="btn btn-sm btn-danger-soft">Covid-19</a></li>
                                <li class="list-inline-item"><a href="#" class="btn btn-sm btn-info-soft">Tâm
                                        sự</a></li>
                            </ul>
                        </div>
                        <!-- Newsletter START -->
                        <div class="bg-light p-4 mt-4 rounded-3 text-center">
                            <h5>Đăng ký thành viên</h5>
                            <p>Đăng ký tham gia Star Today Club để có cơ hội gặp sao mỗi ngày</p>
                            <form>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Tên của bạn">
                                </div>
                                <div class="mb-3">
                                    <input type="tel" class="form-control" pattern="[0-9]{10}"
                                        placeholder="Số điện thoại">
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="Email">
                                </div>
                                <button type="submit" class="btn btn-primary">Đăng ký</button>
                                <!-- <div class="form-text">We don't spam</div> -->
                            </form>
                        </div>
                        <!-- Newsletter END -->
                    </div>
                </div>
                <!-- Sidebar 2 END -->
            </div>
            <!-- Row end -->
        </div>
    </section>
    <!-- TAKLS END -->

    <!-- Divider -->
    <div class="container">
        <div class="border-bottom border-primary border-2 opacity-1"></div>
    </div>
    <!-- BUSSINESS-WRITE START -->
    <section class="pt-4">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- Title -->
                    <div class="mb-4 d-md-flex justify-content-between align-items-center">
                        <div class="title-box-category">
                            <h3 class="parent-cate"> <a href="categorys-bussiness-ads.html" class="inner-title"><i
                                        class="bi bi-badge-ad me-2" aria-hidden="true"></i>Doanh nghiệp viết</a></h3>
                        </div>
                        <a href="#" class="text-body small"><u>Content by: Startoday</u></a>
                    </div>
                    <div class="tiny-slider arrow-hover arrow-blur arrow-dark arrow-round">
                        <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="24"
                            data-loop="true" data-arrow="true" data-dots="false" data-items-xl="4" data-items-md="3"
                            data-items-sm="2" data-items-xs="1" data-autoplaytime="3000" data-speed="1000">


                            <!-- Card item START -->
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/Business-Info/bao-tin-minh-chau.jpg"
                                        alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay Top -->
                                        <div class="w-100 mb-auto d-flex justify-content-end">
                                            <div class="text-end ms-auto">
                                                <!-- Card format icon -->
                                                <div class="icon-md bg-white-soft bg-blur text-white fw-bold rounded-circle"
                                                    title="8.5 rating">8.5</div>
                                            </div>
                                        </div>
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <a href="#" class="badge bg-info mb-2"><i
                                                    class="fas fa-circle me-2 small fw-bold"></i>Bussiness</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single-3.html"
                                            class="btn-link text-reset fw-bold">Trang sức
                                            Bảo Tín Minh Châu cho ngày 'Doanh nhân Việt Nam'</a></h5>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">5 <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">5 phút trước</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Card item END -->
                            <!-- Card item START -->
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/Business-Info/Generali.jpg"
                                        alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <a href="#" class="badge bg-danger mb-2"><i
                                                    class="fas fa-circle me-2 small fw-bold"></i>Insurance</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single-3.html"
                                            class="btn-link text-reset fw-bold">Generali ra
                                            mắt bảo hiểm tai nạn trực tuyến</a></h5>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">5 <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">5 phút trước</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Card item END -->
                            <!-- Card item START -->
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/Business-Info/Dk-bike.png" alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <a href="#" class="badge bg-success mb-2"><i
                                                    class="fas fa-circle me-2 small fw-bold"></i>Bike</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single-3.html"
                                            class="btn-link text-reset fw-bold">Ba mẫu xe
                                            dành cho học sinh của DKBike
                                        </a></h5>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">5 <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">5 phút trước</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Card item END -->
                            <!-- Card item START -->
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/Business-Info/Nuoc-cham.jpg"
                                        alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay Top -->
                                        <div class="w-100 mb-auto d-flex justify-content-end">
                                            <div class="text-end ms-auto">
                                                <!-- Card format icon -->
                                                <div class="icon-md bg-white-soft bg-blur text-white rounded-circle"
                                                    title="This post has images"><i class="fas fa-image"></i></div>
                                            </div>
                                        </div>
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <a href="#" class="badge bg-primary mb-2"><i
                                                    class="fas fa-circle me-2 small fw-bold"></i>Foods</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single-3.html"
                                            class="btn-link text-reset fw-bold">Nước chấm 3
                                            Miền khởi động cuộc thi “Tay nấu yêu thương” mùa 2
                                        </a></h5>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">5 <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">5 phút trước</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Card item END -->
                            <!-- Card item START -->
                            <div class="card">
                                <!-- Card img -->
                                <div class="position-relative">
                                    <img class="card-img" src="assets/images/Business-Info/bds.jpg" alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <!-- Card overlay bottom -->
                                        <div class="w-100 mt-auto">
                                            <a href="#" class="badge bg-warning mb-2"><i
                                                    class="fas fa-circle me-2 small fw-bold"></i>Bất
                                                động sản</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h5 class="card-title"><a href="post-single-3.html"
                                            class="btn-link text-reset fw-bold">Lợi thế kết
                                            nối của khu villa biệt lập Regal Victoria</a></h5>
                                    <!-- Card info -->
                                    <ul class="nav nav-divider align-items-center d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <i class="far fa-comment-alt"></i>
                                                    <span class="ms-3">5 <a href="#"
                                                            class="stretched-link text-reset btn-link">Bình
                                                            luận</a></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">5 phút trước</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
@endsection
