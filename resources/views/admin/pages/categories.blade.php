@extends('layouts.admin')

@section('title', 'Quản lý danh mục')

@section('content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Danh sách danh mục</h3>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
                <div class="col-md-12 col-sm-12 ">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Responsive example<small>Users</small></h2>
                            <ul class="nav navbar-right panel_toolbox">
                                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                                </li>
                                <li><a class="close-link"><i class="fa fa-close"></i></a>
                                </li>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card-box table-responsive">
                                        <p class="text-muted font-13 m-b-30">
                                            Trang quản lý danh mục cho phép admin tạo, chỉnh sửa và xóa các danh mục sản
                                            phẩm. Các danh mục giúp tổ chức sản phẩm
                                            theo từng nhóm, giúp người dùng dễ dàng tìm kiếm và duyệt sản phẩm. Admin có thể
                                            thêm mới danh mục, cập nhật thông tin danh mục hiện tại hoặc xóa danh mục không
                                            còn cần thiết.
                                        </p>
                                        <table id="datatable-buttons" class="table table-striped table-bordered"
                                            style="width: 100%;">
                                            <thead>
                                                <tr role="row">
                                                    <th>Tên danh mục</th>
                                                    <th>Slug</th>
                                                    <th>Mô tả</th>
                                                    <th>Danh mục cha</th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($categories as $category)
                                                    <tr id="category-row-{{ $category->id }}">
                                                        <td>{{ $category->name }}</td>
                                                        <td>{{ $category->slug }}</td>
                                                        <td>{{ $category->description }}</td>
                                                        <td>{{ $category->parent_id }}</td>
                                                        <td>
                                                            <a class="btn btn-app btn-update-category" data-toggle="modal"
                                                                data-target="#modalUpdate-{{ $category->id }}">
                                                                <i class="fa fa-edit"></i>Chỉnh sửa
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a class="btn btn-app btn-delete-category"
                                                                data-id="{{ $category->id }}">
                                                                <i class="fa fa-trash"></i>Xóa
                                                            </a>
                                                        </td>
                                                    </tr>

                                                    <div class="modal fade" id="modalUpdate-{{ $category->id }}"
                                                        tabindex="-1" aria-hidden="true"
                                                        aria-labelledby="categoryModalLabel">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="categoryModalLabel">Chỉnh
                                                                        sửa</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>

                                                                <div class="modal-body">
                                                                    <form method="POST" id="update-category"
                                                                        class="form-horizontal form-label-left"
                                                                        enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="item form-group">
                                                                            <label
                                                                                class="col-form-label col-md-3 col-sm-3 label-align">
                                                                                Tên danh mục <span class="required">*</span>
                                                                            </label>
                                                                            <div class="col-md-6 col-sm-6">
                                                                                <input type="text" id="category-name"
                                                                                    name="name" required
                                                                                    class="form-control"
                                                                                    value="{{ $category->name }}">
                                                                            </div>
                                                                        </div>

                                                                        <div class="item form-group">
                                                                            <label
                                                                                class="col-form-label col-md-3 col-sm-3 label-align">
                                                                                Mô tả <span class="required">*</span>
                                                                            </label>
                                                                            <div class="col-md-6 col-sm-6">
                                                                                <input type="text"
                                                                                    id="category-description"
                                                                                    name="description" required
                                                                                    class="form-control"
                                                                                    value="{{ $category->description }}">
                                                                            </div>
                                                                        </div>

                                                                        <div class="item form-group">
                                                                            <label
                                                                                class="col-form-label col-md-3 col-sm-3 label-align">
                                                                                Danh mục cha
                                                                            </label>
                                                                            <div class="col-md-6 col-sm-6">
                                                                                <select class="form-control"
                                                                                    name="parent_id" id="parent_id">
                                                                                    <option value="">Chon danh muc
                                                                                    </option>
                                                                                    @foreach ($cate as $item)
                                                                                        <option value="{{ $item->id }}"
                                                                                            {{ $category->id == $item->id ? 'selected' : '' }}>
                                                                                            {{ $item->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal">Quay lại</button>
                                                                    <button type="button"
                                                                        class="btn btn-primary btn-update-submit-category"
                                                                        data-id="{{ $category->id }}">
                                                                        Chỉnh sửa
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
