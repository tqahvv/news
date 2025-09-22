@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm')

@section('content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Danh sách bài viết</h3>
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
                                        <p class="text-muted font-13 m-b-30"></p>
                                        <table id="datatable-buttons" class="table table-striped table-bordered"
                                            style="width: 100%;">
                                            <thead>
                                                <tr role="row">
                                                    <th>Hình ảnh</th>
                                                    <th>Tên bài viết</th>
                                                    <th>Danh mục</th>
                                                    <th>Slug</th>
                                                    <th>Mô tả ngắn</th>
                                                    <th>Nội dung</th>
                                                    <th>Trạng thái</th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($posts as $post)
                                                    <tr id="post-row-{{ $post->id }}">
                                                        <td>
                                                            <img src="{{ $post->featured_image_url }}"
                                                                alt="{{ $post->title }}" class="image-post"
                                                                style="width: 100px; height: auto;">
                                                        </td>
                                                        <td>{{ $post->title }}</td>
                                                        <td>{{ $post->category->name }}</td>
                                                        <td>{{ $post->slug }}</td>
                                                        <td>{{ Str::limit($post->excerpt, 50, '...') }}</td>
                                                        <td>{{ Str::limit($post->content, 100, '...') }}</td>
                                                        <td>
                                                            @if ($post->status === 'draft')
                                                                <span class="badge badge-secondary">Bản nháp</span>
                                                            @elseif ($post->status === 'pending')
                                                                <span class="badge badge-warning">Chờ duyệt</span>
                                                            @elseif ($post->status === 'published')
                                                                <span class="badge badge-success">Đã xuất bản</span>
                                                            @endif
                                                        </td>

                                                        </td>
                                                        <td>
                                                            <a class="btn btn-app btn-update-post" data-toggle="modal"
                                                                data-target="#modalUpdate-{{ $post->id }}">
                                                                <i class="fa fa-edit"></i>Chỉnh sửa
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a class="btn btn-app btn-delete-post"
                                                                data-id="{{ $post->id }}">
                                                                <i class="fa fa-trash"></i>Xóa
                                                            </a>
                                                        </td>
                                                    </tr>

                                                    <div class="modal fade" id="modalUpdate-{{ $post->id }}"
                                                        tabindex="-1" aria-labelledby="postModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="postModalLabel">Chỉnh
                                                                        sửa</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form id="update-post" method="POST"
                                                                        class="form-horizontal form-label-left"
                                                                        enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="item form-group">
                                                                            <label
                                                                                class="col-form-label col-md-3 col-sm-3 label-align"
                                                                                for="post-name">Tên bài viết
                                                                                <span class="required">*</span>
                                                                            </label>
                                                                            <div class="col-md-6 col-sm-6 ">
                                                                                <input type="text" id="post-name"
                                                                                    name="title" required
                                                                                    class="form-control"
                                                                                    value="{{ $post->title }}">
                                                                            </div>
                                                                        </div>

                                                                        <div class="item form-group">
                                                                            <label
                                                                                class="col-form-label col-md-3 col-sm-3 label-align"
                                                                                for="post-name">Danh mục
                                                                                <span class="required">*</span>
                                                                            </label>
                                                                            <div class="col-md-6 col-sm-6 ">
                                                                                <select name="category_id"
                                                                                    id="post-category-{{ $post->id }}"
                                                                                    required="required"
                                                                                    class="form-control">
                                                                                    <option value="">Chọn danh mục
                                                                                    </option>
                                                                                    @foreach ($categories as $category)
                                                                                        <option value="{{ $category->id }}"
                                                                                            {{ $post->category_id == $category->id ? 'selected' : '' }}>
                                                                                            {{ $category->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="item form-group">
                                                                            <label
                                                                                class="col-form-label col-md-3 col-sm-3 label-align"
                                                                                for="post-description">Mô tả
                                                                                ngắn
                                                                                <span class="required">*</span>
                                                                            </label>
                                                                            <div class="col-md-6 col-sm-6 ">
                                                                                <textarea type="text" id="post-excerpt" name="excerpt" required class="form-control">{{ $post->excerpt }}</textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="item form-group">
                                                                            <label
                                                                                class="col-form-label col-md-3 col-sm-3 label-align"
                                                                                for="post-description">Nội
                                                                                dung
                                                                                <span class="required">*</span>
                                                                            </label>
                                                                            <div class="col-md-6 col-sm-6 ">
                                                                                <textarea type="text" id="post-content" name="content" required class="form-control">{{ $post->content }}</textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="item form-group">
                                                                            <label
                                                                                class="col-form-label col-md-3 col-sm-3 label-align"
                                                                                for="post-images-{{ $post->id }}">Hình
                                                                                ảnh</label>
                                                                            <div class="col-md-6 col-sm-6 ">
                                                                                <label class="custom-file-upload"
                                                                                    for="post-image-{{ $post->id }}">
                                                                                    Chọn ảnh
                                                                                </label>
                                                                                <input type="file"
                                                                                    data-id="{{ $post->id }}"
                                                                                    name="image" accept="image/*"
                                                                                    class="post-image"
                                                                                    id="post-image-{{ $post->id }}"
                                                                                    style="display: none">
                                                                                <img src="{{ asset('storage/' . $post->featured_image) }}"
                                                                                    alt="{{ $post->title }}"
                                                                                    style="max-width: 150px; height: auto; border:1px solid #ddd; border-radius:5px;"
                                                                                    id="image-preview-{{ $post->id }}">
                                                                            </div>
                                                                        </div>

                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal">Quay lại</button>
                                                                    <button type="button"
                                                                        class="btn btn-primary btn-update-submit-post"
                                                                        data-id="{{ $post->id }}">Chỉnh sửa</button>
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
