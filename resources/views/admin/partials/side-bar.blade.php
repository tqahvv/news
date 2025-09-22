<div class="col-md-3 left_col">
    <div class="left_col scroll-view">
        <div class="navbar nav_title" style="border: 0;">
            <a href="index.html" class="site_title"><i class="fa fa-paw"></i> <span>VEGGIE!</span></a>
        </div>

        <div class="clearfix"></div>

        <div class="profile clearfix">
            <div class="profile_pic">
                <img src="{{ asset('assets/admin/images/img.jpg') }}" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
                <span>Xin chào,</span>
                <h2>Admin</h2>
            </div>
        </div>

        <br />

        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                <h3>Tổng quan</h3>
                @php
                    $adminUser = Auth::guard('admin')->user();
                @endphp
                <ul class="nav side-menu" id="sidebar-menu">
                    <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home"></i> Dashboard </a></li>

                    @if ($adminUser->role->permissions->contains('name', 'manage_user'))
                        <li><a href="{{ route('admin.users') }}"><i class="fa fa-users"></i> Quản lý người dùng</a></li>
                    @endif

                    @if ($adminUser->role->permissions->contains('name', 'manage_cate'))
                        <li><a href="#"><i class="fa fa-list"></i> Quản lý danh mục <span
                                    class="fa fa-chevron-down"></span></a>
                            <ul class="nav child_menu">
                                <li><a href="{{ route('admin.categories.add') }}">Thêm danh mục</a></li>
                                <li><a href="{{ route('admin.categories') }}">Danh sách danh mục</a></li>
                            </ul>
                        </li>
                    @endif

                    @if (
                        $adminUser->role->permissions->contains('name', 'create_post') ||
                            $adminUser->role->permissions->contains('name', 'edit_post') ||
                            $adminUser->role->permissions->contains('name', 'delete_post') ||
                            $adminUser->role->permissions->contains('name', 'publish_post'))
                        <li><a href="#"><i class="fa fa-file-text"></i> Quản lý bài viết <span
                                    class="fa fa-chevron-down"></span></a>
                            <ul class="nav child_menu">
                                <li><a href="{{ route('admin.posts.index') }}">Danh sách bài viết</a></li>
                                @if ($adminUser->role->permissions->contains('name', 'create_post'))
                                    <li><a href="{{ route('admin.post.add') }}">Tạo bài viết</a></li>
                                @endif
                                @if ($adminUser->role->permissions->contains('name', 'edit_post'))
                                    <li><a href="">Chỉnh sửa bài viết</a></li>
                                @endif
                                @if ($adminUser->role->permissions->contains('name', 'delete_post'))
                                    <li><a href="">Xóa bài viết</a></li>
                                @endif
                                @if ($adminUser->role->permissions->contains('name', 'publish_post'))
                                    <li><a href="">Duyệt bài viết</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="sidebar-footer hidden-small">
            <a data-toggle="tooltip" data-placement="top" title="Đăng xuất" href="{{ route('admin.logout') }}">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
            </a>
        </div>
    </div>
</div>
