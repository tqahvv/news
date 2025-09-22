@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('content')
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Quản lý người dùng</h3>
                </div>
            </div>

            <div class="clearfix"></div>

            <div class="x_panel">
                <div class="x_content">
                    <div class="clearfix"></div>
                    <div class="row">
                        @foreach ($users as $user)
                            <div class="col-md-4 col-sm-4 d-flex align-items-stretch profile_details">
                                <div class="well profile_view w-100">
                                    <div class="col-sm-12">
                                        <h4 class="brief text-uppercase"><i>{{ optional($user->role)->name }}</i></h4>
                                        <div class="left col-sm-7" style="padding: 0 0 0 5px">
                                            <h2>{{ $user->name }}</h2>
                                            <p><strong>Email: </strong> {{ $user->email }} </p>
                                            <ul class="list-unstyled">
                                                <li><i class="fa fa-building"></i> Address: {{ $user->address }}</li>
                                                <li><i class="fa fa-phone"></i> Phone: {{ $user->phone_number }}</li>
                                            </ul>
                                        </div>
                                        <div class="right col-sm-5 text-center" style="padding: 0 2px 0 0">
                                            <img src="{{ asset('storage/' . ($user->avatar ?? 'uploads/admin/user.png')) }}"
                                                alt="" class="img-circle img-fluid">
                                        </div>
                                    </div>
                                    <div class=" bottom text-center">
                                        <div class=" col-sm-12 emphasis">
                                            @if ($user->role->name == 'author')
                                                <button type="button" class="btn btn-primary btn-sm upgradeStaff"
                                                    data-userid="{{ $user->id }}">
                                                    <i class="fa fa-user"> </i> Tác giả
                                                </button>
                                                {{-- @if ($user->status == 'banned')
                                                    <button type="button" class="btn btn-success btn-sm changeStatus"
                                                        data-userid="{{ $user->id }}" data-status="active">
                                                        <i class="fa fa-check"> </i> Bỏ chặn
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-warning btn-sm changeStatus"
                                                        data-userid="{{ $user->id }}" data-status="banned">
                                                        <i class="fa fa-check"> </i> Chặn
                                                    </button>
                                                @endif --}}

                                                {{-- @if ($user->status == 'deleted')
                                                    <button type="button" class="btn btn-success btn-sm changeStatus"
                                                        data-userid="{{ $user->id }}" data-status="active">
                                                        <i class="fa fa-check"> </i> Khôi phục
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-danger btn-sm changeStatus"
                                                        data-userid="{{ $user->id }}" data-status="deleted">
                                                        <i class="fa fa-check"> </i> Xóa
                                                    </button>
                                                @endif --}}
                                            @endif
                                            @if ($user->role->name == 'editor')
                                                <button type="button" class="btn btn-primary btn-sm upgradeStaff"
                                                    data-userid="{{ $user->id }}">
                                                    <i class="fa fa-user"> </i> Biên tập viên
                                                </button>
                                            @endif
                                            @if ($user->role->name == 'admin')
                                                <button type="button" class="btn btn-primary btn-sm upgradeStaff"
                                                    data-userid="{{ $user->id }}">
                                                    <i class="fa fa-user"> </i> Người quản lý
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
