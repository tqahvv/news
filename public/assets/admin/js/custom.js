$(document).ready(function () {
    $(document).on("click", ".upgradeStaff", function (e) {
        let button = $(this);
        let userId = button.data("userid");

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });

        $.ajax({
            url: "user/upgrade",
            type: "POST",
            data: {
                user_id: userId,
            },
            success: function (response) {
                if (response.status) {
                    toastr.success(response.message);
                    button
                        .closest(".profile_view")
                        .find(".brief i")
                        .text("EDITOR");
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON.error);
            },
        });
    });

    $(document).on("click", ".btn-update-submit-category", function (e) {
        e.preventDefault();
        let button = $(this);
        let categoryId = button.data("id");
        let form = button.closest(".modal").find("form");
        let formData = new FormData(form[0]);
        formData.append("category_id", categoryId);

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });

        $.ajax({
            url: "categories/update",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            success: function (response) {
                if (response.status) {
                    toastr.success(response.message);
                    let categoryId = response.data.id;

                    let newRow = `
                        <tr id="category-row-${categoryId}">
                            <td>${response.data.name}</td>
                            <td>${response.data.slug}</td>
                            <td>${response.data.description}</td>
                            <td>${response.data.parent_id}</td>
                            <td>
                                <a class="btn btn-app btn-update-category" data-modal="modal" data-target="#modalUpdate-${categoryId}"><i class="fa fa-edit"></i>Chỉnh sửa</a>                                
                            </td>
                            <td>
                                <a class="btn btn-app btn-delete-category" data-id="${categoryId}"><i class="fa fa-trash"></i>Xóa</a>
                            </td>
                        </tr>`;

                    $("#category-row-" + categoryId).replaceWith(newRow);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON.error);
            },
            complete: function () {
                button.prop("disabled", false);
                button.text("Chỉnh sửa");
            },
        });
    });

    $(document).on("click", ".btn-delete-category", function (e) {
        e.preventDefault();
        let button = $(this);
        let categoryId = button.data("id");
        let row = button.closest("tr");

        if (confirm("Bạn có chắc chắn muốn xóa danh mục này?")) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });

            $.ajax({
                url: "categories/delete",
                type: "POST",
                data: {
                    category_id: categoryId,
                },
                success: function (response) {
                    if (response.status) {
                        toastr.success(response.message);
                        row.fadeOut(300, function () {
                            $(this).remove();
                        });
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function (xhr) {
                    alert(xhr.responseJSON.error);
                },
            });
        }
    });

    $("#post-image").change(function (e) {
        let file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                $("#image-preview").attr("src", e.target.result);
            };
            reader.readAsDataURL(file);
        } else {
            $("#image-preview").attr("src", "");
        }
    });

    $(".post-image").change(function (e) {
        let file = this.files[0];
        let postId = $(this).data("id");
        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                $("#image-preview-" + postId).attr("src", e.target.result);
            };
            reader.readAsDataURL(file);
        } else {
            $("#image-preview-" + postId).attr("src", "");
        }
    });

    $(document).on("click", ".btn-update-submit-post", function (e) {
        let button = $(this);
        let postId = button.data("id");
        let form = button.closest(".modal").find("form");
        let formData = new FormData(form[0]);
        formData.append("post_id", postId);

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });

        $.ajax({
            url: "post/update",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
                button.prop("disabled", true);
                button.text("dang cap nhat");
            },
            success: function (response) {
                if (response.status) {
                    let re = response.data;
                    let postId = re.id;
                    let saltHtml = "";
                    if (re.salt === "draft") {
                        saltHtml = `<span class="badge badge-secondary">Bản nháp</span>`;
                    } else if (re.salt === "pending") {
                        saltHtml = `<span class="badge badge-warning">Chờ duyệt</span>`;
                    } else if (re.salt === "published") {
                        saltHtml = `<span class="badge badge-success">Đã xuất bản</span>`;
                    }
                    let newRow = `
                    <tr id="post-row-${postId}">
                        <td>
                            <img src="${re.featured_image_url}"
                                alt="${re.title}" class="image-post"
                                style="width: 100px; height: auto;">
                        </td>
                        <td>${re.title}</td>
                        <td>${re.category_name}</td>
                        <td>${re.slug}</td>
                        <td>${re.excerpt}</td>
                        <td>${re.content}</td>                        
                        <td>${re.saltHtml}</td>                        
                        <td>
                            <a class="btn btn-app btn-update-post" data-toggle="modal"
                                data-target="#modalUpdate-${postId}">
                                <i class="fa fa-edit"></i>Chỉnh sửa
                            </a>
                        </td>
                        <td>
                            <a class="btn btn-app btn-delete-post"
                                data-id="${postId}">
                                <i class="fa fa-trash"></i>Xóa
                            </a>
                        </td>
                    </tr>
                    `;

                    $("#post-row-" + postId).replaceWith(newRow);
                    toastr.success(response.message);
                    $("#modalUpdate-" + postId).modal("hide");
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message);
            },
        });
    });

    $(document).on("click", ".btn-delete-post", function (e) {
        e.preventDefault();
        let button = $(this);
        let postId = button.data("id");
        let row = button.closest("tr");

        if (confirm("Bạn có chắc chắn muốn xóa sản phẩm này?")) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });

            $.ajax({
                url: "post/delete",
                type: "POST",
                data: {
                    post_id: postId,
                },
                success: function (response) {
                    if (response.status) {
                        toastr.success(response.message);
                        row.fadeOut(300, function () {
                            $(this).remove();
                        });
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function (xhr) {
                    alert(xhr.responseJSON.error);
                },
            });
        }
    });
});
