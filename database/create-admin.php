<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$email = trim((string) ($argv[1] ?? readline('Email quản trị: ')));
$name = trim((string) ($argv[2] ?? readline('Tên hiển thị: ')));
$password = (string) readline('Mật khẩu (tối thiểu 12 ký tự): ');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '' || strlen($password) < 12) {
    fwrite(STDERR, "Email, tên hoặc mật khẩu không hợp lệ.\n");
    exit(1);
}

$statement = db()->prepare(
    'INSERT INTO users (name, email, password_hash, role, language, status)
     VALUES (:name, :email, :password_hash, "admin", "vi", "active")'
);
try {
    $statement->execute([
        ':name' => $name,
        ':email' => mb_strtolower($email),
        ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    fwrite(STDOUT, "Đã tạo quản trị viên. Hãy lưu thông tin đăng nhập an toàn.\n");
} catch (PDOException $exception) {
    error_log('Admin creation failed: ' . $exception->getMessage());
    fwrite(STDERR, "Không thể tạo tài khoản. Kiểm tra email đã tồn tại và kết nối database.\n");
    exit(1);
}
