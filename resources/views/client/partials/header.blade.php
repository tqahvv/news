<header class="navbar-light navbar-sticky header-static">
    <div class="navbar-top d-none d-lg-block small">
        <div class="container">
            <div class="d-md-flex justify-content-between align-items-center my-2">
                <ul class="nav">
                    <li class="nav-item">
                        <a class="nav-link" href="login.html">Join</a>
                    </li>
                    <li class="nav-item">
                        <a id="time" class="nav-link"></a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link px-2 fs-5" href="#"><i class="fab fa-facebook-square"></i></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 fs-5" href="#"><i class="fab fa-twitter-square"></i></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 fs-5" href="#"><i class="fab fa-linkedin"></i></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 fs-5" href="#"><i class="fab fa-youtube-square"></i></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ps-2 pe-0 fs-5" href="#"><i
                                    class="fab fa-instagram-square"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Divider -->
            <div class="border-bottom border-2 border-primary opacity-1"></div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <!-- Responsive navbar Canvas -->
            <button class="navbar-toggler" role="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                aria-controls="offcanvasExample" aria-expanded="false" aria-label="Toggle navigation">
                <span class="text-body h6 d-none d-sm-inline-block"></span>
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Main navbar START -->
            <a class="navbar-brand mx-0" href="index.html">
                <img class="navbar-brand-item light-mode-item" src="{{ asset('assets/client/images/logo.svg') }}"
                    alt="logo">
                <!-- <img class="navbar-brand-item dark-mode-item" src="assets/images/logo-light.svg" alt="logo"> -->
            </a>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample"
                aria-controls="offcanvasExampleLabel">
                <div class="offcanvas-header justify-content-end">
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-header d-flex d-lg-none">
                    <img class="light-mode-item" src="{{ asset('assets/client/images/logo.svg') }}" alt="logo">
                    <img class="dark-mode-item my-3" src="{{ asset('assets/client/images/logo-light.svg') }}"
                        alt="logo">

                    </a>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav navbar-nav-scroll mx-auto">

                        <!-- Nav item 1 -->
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="/">Trang chủ</a>
                        </li>
                        @foreach ($categories as $category)
                            <li class="nav-item dropdown dropdown-fullwidth">
                                <a class="nav-link" href="{{ route('category.posts', $category->slug) }}">
                                    {{ $category->name }}</a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>

            <div class="nav flex-nowrap align-items-end">
                <div class="nav-item mx-0">
                    <a href="login.html" class="nav-link btn btn-sm mb-0 mx-0"><i class="fa fa-user fs-5"></i></a>
                </div>
                <div class="nav-item dropdown dropdown-toggle-icon-none nav-search d-none d-md-block">
                    <a class="nav-link dropdown-toggle" role="button" href="#" id="navSearch"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-search fs-5"> </i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow rounded p-2" aria-labelledby="navSearch">
                        <form class="rounded position-relative">
                            <input class="form-control pe-5 bg-light" type="search" placeholder="Search the blog"
                                aria-label="Search">
                            <button
                                class="btn bg-transparent px-2 py-0 position-absolute top-50 end-0 translate-middle-y"
                                type="submit"><i class="bi bi-search fs-5"> </i></button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </nav>
</header>
