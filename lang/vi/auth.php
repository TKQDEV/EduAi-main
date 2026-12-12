<?php

return [
    'failed' => 'Email hoặc mật khẩu không chính xác.',
    'password' => 'Mật khẩu không chính xác.',
    'throttle' => 'Bạn đăng nhập sai quá nhiều lần. Vui lòng thử lại sau :seconds giây.',
    'locked' => 'Tài khoản của bạn đã bị khoá. Vui lòng liên hệ quản trị viên.',

    'ui' => [
        'login' => [
            'page_title' => 'Đăng nhập',
            'heading' => 'Chào mừng trở lại 👋',
            'description' => 'Đăng nhập để tiếp tục hành trình học tập của bạn.',
            'email' => 'Email',
            'password' => 'Mật khẩu',
            'email_placeholder' => 'ban@email.com',
            'password_placeholder' => '••••••••',
            'forgot_password' => 'Quên mật khẩu?',
            'remember' => 'Ghi nhớ đăng nhập',
            'submit' => 'Đăng nhập',
            'no_account' => 'Chưa có tài khoản?',
            'register' => 'Đăng ký miễn phí',
            'google' => 'Đăng nhập với Google',
            'demo_title' => 'Tài khoản demo (mật khẩu: password)',
            'demo_roles' => [
                'admin' => 'Quản trị viên',
                'instructor' => 'Giảng viên',
                'student' => 'Học viên',
            ],
        ],

        'register' => [
            'page_title' => 'Đăng ký',
            'heading' => 'Tạo tài khoản mới',
            'description' => 'Miễn phí và chỉ mất chưa đầy 1 phút.',
            'name' => 'Họ tên',
            'name_placeholder' => 'Nguyễn Văn A',
            'email' => 'Email',
            'password' => 'Mật khẩu',
            'password_hint' => 'Tối thiểu 8 ký tự.',
            'password_confirmation' => 'Xác nhận mật khẩu',
            'agreement' => 'Bằng việc đăng ký, bạn đồng ý với',
            'terms' => 'Điều khoản sử dụng',
            'privacy' => 'Chính sách bảo mật',
            'submit' => 'Đăng ký',
            'have_account' => 'Đã có tài khoản?',
            'login' => 'Đăng nhập',
            'google' => 'Đăng ký với Google',
            'and' => 'và',
            'of_site' => 'của EduVerse.',
        ],

        'forgot' => [
            'page_title' => 'Quên mật khẩu',
            'heading' => 'Quên mật khẩu?',
            'description' => 'Nhập email đã đăng ký, chúng tôi sẽ gửi liên kết để bạn đặt lại mật khẩu.',
            'email' => 'Email',
            'submit' => 'Gửi liên kết đặt lại mật khẩu',
            'back_to_login' => 'Quay lại đăng nhập',
        ],

        'reset' => [
            'page_title' => 'Đặt lại mật khẩu',
            'heading' => 'Đặt lại mật khẩu',
            'description' => 'Nhập mật khẩu mới cho tài khoản của bạn.',
            'email' => 'Email',
            'password' => 'Mật khẩu mới',
            'password_hint' => 'Tối thiểu 8 ký tự.',
            'password_confirmation' => 'Xác nhận mật khẩu',
            'submit' => 'Đặt lại mật khẩu',
        ],

        'confirm' => [
            'page_title' => 'Xác nhận mật khẩu',
            'heading' => 'Xác nhận mật khẩu',
            'description' => 'Đây là khu vực bảo mật. Vui lòng nhập lại mật khẩu để tiếp tục.',
            'password' => 'Mật khẩu',
            'submit' => 'Xác nhận',
        ],

        'verify' => [
            'page_title' => 'Xác thực email',
            'heading' => 'Kiểm tra hộp thư của bạn',
            'description_before' => 'Chúng tôi đã gửi liên kết xác thực tới',
            'description_after' => 'Vui lòng bấm vào liên kết trong email để kích hoạt tài khoản.',
            'resent' => 'Đã gửi lại liên kết xác thực mới tới email của bạn.',
            'resend' => 'Gửi lại email xác thực',
            'logout' => 'Đăng xuất',
            'local_notice' => 'Môi trường local: xem email tại',
            'mailpit' => 'Mailpit (localhost:7003)',
        ],

        'google' => [
            'continue' => 'Tiếp tục với Google',
            'divider' => 'hoặc dùng email',
        ],
    ],
    'mail' => [
        'greeting' => 'Xin chào :name!',
        'salutation' => 'Trân trọng, đội ngũ EduVerse',
        'verify' => [
            'subject' => 'Xác thực địa chỉ email - EduVerse',
            'intro' => 'Cảm ơn bạn đã đăng ký tài khoản EduVerse. Vui lòng bấm nút bên dưới để xác thực email.',
            'action' => 'Xác thực email',
            'ignore' => 'Nếu bạn không tạo tài khoản, hãy bỏ qua email này.',
        ],
        'reset' => [
            'subject' => 'Đặt lại mật khẩu - EduVerse',
            'intro' => 'Bạn nhận được email này vì có yêu cầu đặt lại mật khẩu cho tài khoản của bạn.',
            'action' => 'Đặt lại mật khẩu',
            'expiry' => 'Liên kết có hiệu lực trong :minutes phút.',
            'ignore' => 'Nếu bạn không yêu cầu đặt lại mật khẩu, hãy bỏ qua email này.',
        ],
    ],
];
