# Chạy EduVerse bằng Docker

Hướng dẫn đầy đủ đã được chuyển vào **[README.md](README.md)**:

- Cài đặt: mục 3
- Tài khoản demo: mục 4
- Lệnh thường dùng: mục 6
- Hiệu năng trên Windows: mục 7
- Xử lý sự cố: mục 10

Tóm tắt nhanh:

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose restart app
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
docker compose exec vite npm run build
```

| Dịch vụ | Địa chỉ |
|---|---|
| Website | http://localhost:7000 |
| MySQL | localhost:7001 (eduverse / secret) |
| phpMyAdmin | http://localhost:7002 (root / root) |
| Mailpit | http://localhost:7003 |
