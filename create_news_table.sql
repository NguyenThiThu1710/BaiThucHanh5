CREATE DATABASE IF NOT EXISTS web_db;
USE web_db;

CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    summary TEXT NOT NULL,
    content LONGTEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO news (title, summary, content, category, created_at) VALUES
('AI thay đổi ngành công nghệ', 'Trí tuệ nhân tạo đang phát triển mạnh.', 'Nội dung chi tiết về AI...', 'Công nghệ', NOW()),
('Điện thoại mới ra mắt', 'Một mẫu điện thoại thông minh vừa được công bố.', 'Nội dung chi tiết...', 'Công nghệ', NOW()),
('Bóng đá Việt Nam thắng lớn', 'Đội tuyển Việt Nam có chiến thắng ấn tượng.', 'Nội dung chi tiết...', 'Thể thao', NOW()),
('Giải bóng chuyền sinh viên', 'Giải đấu bóng chuyền diễn ra sôi nổi.', 'Nội dung chi tiết...', 'Thể thao', NOW()),
('Cuộc sống xanh', 'Nhiều người chọn lối sống thân thiện môi trường.', 'Nội dung chi tiết...', 'Đời sống', NOW()),
('Ẩm thực đường phố', 'Các món ăn đường phố thu hút giới trẻ.', 'Nội dung chi tiết...', 'Đời sống', NOW()),
('Công nghệ web hiện đại', 'AJAX giúp website hoạt động mượt hơn.', 'Nội dung chi tiết...', 'Công nghệ', NOW()),
('Robot trong nhà máy', 'Robot đang được ứng dụng rộng rãi.', 'Nội dung chi tiết...', 'Công nghệ', NOW()),
('World Cup sắp khởi tranh', 'Người hâm mộ mong chờ giải đấu lớn.', 'Nội dung chi tiết...', 'Thể thao', NOW()),
('Chạy bộ tốt cho sức khỏe', 'Chạy bộ giúp cải thiện thể lực.', 'Nội dung chi tiết...', 'Thể thao', NOW()),
('Du lịch cuối tuần', 'Nhiều điểm đến gần thành phố được yêu thích.', 'Nội dung chi tiết...', 'Đời sống', NOW()),
('Học lập trình PHP', 'PHP vẫn phổ biến trong lập trình web.', 'Nội dung chi tiết...', 'Công nghệ', NOW()),
('Tin thể thao học đường', 'Các hoạt động thể thao trong trường học.', 'Nội dung chi tiết...', 'Thể thao', NOW()),
('Gia đình và cuộc sống', 'Những câu chuyện đời sống thường ngày.', 'Nội dung chi tiết...', 'Đời sống', NOW()),
('Bảo mật website', 'Bảo mật là yếu tố quan trọng khi làm web.', 'Nội dung chi tiết...', 'Công nghệ', NOW());