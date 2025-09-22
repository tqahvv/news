<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Trang đăng nhập Admin</title>

    <!-- Bootstrap -->
    <link href="{{ asset('assets/admin/vendors/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="{{ asset('assets/admin/vendors/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <!-- NProgress -->
    <link href="{{ asset('assets/admin/vendors/nprogress/nprogress.css') }}" rel="stylesheet">
    <!-- Animate.css -->
    <link href="{{ asset('assets/admin/vendors/animate.css/animate.min.css') }}" rel="stylesheet">
    <!-- Custom Theme Style -->
    <link href="{{ asset('assets/admin/build/css/custom.min.css') }}" rel="stylesheet">
</head>

<body class="login">
    <div>
        <a class="hiddenanchor" id="signup"></a>
        <a class="hiddenanchor" id="signin"></a>

        <div class="login_wrapper">
            <div class="animate form login_form">
                <section class="login_content">
                    <form method="POST" action="{{ route('admin.login.post') }}">
                        @csrf
                        <h1>Đăng nhập</h1>
                        <div>
                            <input type="email" class="form-control" name="email" placeholder="Email" required />
                        </div>
                        <div>
                            <input type="password" class="form-control" name="password" placeholder="Mật khẩu"
                                required />
                        </div>
                        <div>
                            <button type="submit" class="btn btn-default submit" style="border: solid 1px #ccc">Đăng
                                nhập</button>
                            {{-- <a class="reset_pass" href="#">Quên mật khẩu?</a> --}}
                        </div>

                        <div class="clearfix"></div>

                        <div class="separator">
                            {{-- <p class="change_link">Bạn chưa có tài khoản?
                                <a href="#signup" class="to_register"> Tạo tài khoản mới </a>
                            </p> --}}

                            <div class="clearfix"></div>
                            <br />

                            <div>
                                <h1><i class="fa fa-paw"></i> Xin chào, xin chào!</h1>
                                <p>Chào mừng bạn đăng nhập vào trang quản trị Admin</p>
                            </div>
                        </div>
                    </form>
                </section>
            </div>

            <div id="register" class="animate form registration_form">
                <section class="login_content">
                    <form>
                        <h1>Tạo tài khoản</h1>
                        <div>
                            <input type="text" class="form-control" placeholder="Họ và tên" required />
                        </div>
                        <div>
                            <input type="email" class="form-control" placeholder="Email" required />
                        </div>
                        <div>
                            <input type="password" class="form-control" placeholder="Mật khẩu" required />
                        </div>
                        <div>
                            <a class="btn btn-default submit" href="index.html">Submit</a>
                        </div>

                        <div class="clearfix"></div>

                        <div class="separator">
                            <p class="change_link">Already a member ?
                                <a href="#signin" class="to_register"> Log in </a>
                            </p>

                            <div class="clearfix"></div>
                            <br />

                            <div>
                                <h1><i class="fa fa-paw"></i> Xin chào, xin chào!</h1>
                                <p>Chào mừng bạn đăng nhập vào trang quản trị Admin</p>
                            </div>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
</body>

</html>
