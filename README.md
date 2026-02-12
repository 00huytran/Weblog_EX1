## Mô tả sản phẩm
Đây là ứng dụng Weblog đơn giản xây dựng bằng Laravel, giúp quản lý và hiển thị các bài viết (blog post) với các thao tác cơ bản như tạo, xem, sửa và xóa.

## Các chức năng chính
- **Quản lý bài viết (CRUD)**:
  - **Tạo mới** bài viết với tiêu đề, nội dung (và các trường liên quan nếu có).
  - **Danh sách** tất cả bài viết.
  - **Xem chi tiết** một bài viết.
  - **Chỉnh sửa / cập nhật** bài viết.
  - **Xóa** bài viết.
- **Giao diện web cơ bản**:
  - Hiển thị danh sách bài viết trên trang chủ.
  - Điều hướng giữa các trang tạo, sửa, xem chi tiết.
  - Trang dashboard hiển thị danh sách bài viết của riêng người dùng đã đăng nhập.
- **Xác thực & phân quyền**:
  - Đăng ký, đăng nhập, đăng xuất người dùng.
  - Chỉ người dùng đã đăng nhập mới được tạo / sửa / xóa bài viết.
  - Mỗi người chỉ chỉnh sửa và xóa được bài viết của chính họ.
- **Upload & quản lý ảnh**:
  - Cho phép upload ảnh minh họa cho bài viết (lưu ở storage public).
  - Tự động xóa ảnh cũ khi cập nhật hoặc xóa bài viết.
- **Gửi email**:
  - Gửi email (ví dụ: `WelcomeMail`) khi tạo bài viết mới.

## Công nghệ sử dụng
- **Backend**: Laravel (PHP Framework).
- **Cơ sở dữ liệu**: MySQL.
- **Frontend**: Blade template của Laravel, HTML, CSS, JavaScript cơ bản.

## Các kỹ thuật Laravel áp dụng
- **Routing**: Định nghĩa các route cho trang danh sách, tạo mới, chỉnh sửa, xóa và xem chi tiết bài viết.
- **Eloquent ORM**: Sử dụng model để thao tác với bảng bài viết trong cơ sở dữ liệu.
- **Request Validation**: Kiểm tra dữ liệu đầu vào khi tạo/sửa bài viết.
- **Blade Template**: Tách layout, sử dụng section/yield, include partials để tái sử dụng giao diện.
- **Pagination** : Phân trang danh sách bài viết khi số lượng lớn.
- **Migration & Seeder** : Tạo bảng và dữ liệu mẫu cho bài viết.
- **RESTful Controller**: Tổ chức các action index/create/store/show/edit/update/destroy theo chuẩn REST.
- **Authentication**: Sử dụng `Auth` để đăng ký, đăng nhập, đăng xuất; middleware `auth` và `guest` để giới hạn truy cập route.
- **Authorization (Gate & Policy)**: Dùng `Gate`/`PostPolicy` để đảm bảo chỉ chủ sở hữu bài viết được phép sửa/xóa.
- **Route Model Binding**: Tự động inject `Post`/`User` model từ tham số route vào controller.
- **File Storage**: Dùng `Storage` (disk `public`) để lưu và xóa file ảnh bài viết.
- **Mail**: Sử dụng `Mailable` (`WelcomeMail`) để gửi email khi tạo bài viết.
- **Blade Components**: Tận dụng các component để tái sử dụng giao diện và hiển thị flash message.