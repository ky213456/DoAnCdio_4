# BẢNG PHÂN CÔNG NHIỆM VỤ HỆ THỐNG THEO MÔ HÌNH VERTICAL SLICE (TỰ CHỦ - GIẢM PHỤ THUỘC TỐI ĐA)
## DỰ ÁN: WEBSITE QUẢN LÝ BÁN HÀNG THIẾT BỊ ĐIỆN TỬ TÍCH HỢP AI TƯ VẤN KHÁCH HÀNG (TECHMART AI)

> **Mã dự án:** `WQBH-TBĐT-AI`  
> **Học phần:** Công nghệ phần mềm chuyên sâu (CS445 / SE)  
> **Đơn vị đào tạo:** Khoa Công Nghệ Thông Tin - Trường Đại Học Duy Tân  
> **Giảng viên hướng dẫn (GVHD):** ThS. Nguyễn Phúc Minh Tú (minhtu0123@gmail.com - 0987.070.219)  
> **Thời gian thực hiện:** 24/10/2026 – 24/12/2026 (6 Sprints Agile/Scrum)  
> **Nhóm thực hiện:** NHÓM 1 (5 Thành viên)  
> **Triết lý tái cấu trúc (Vertical Slices - Độc lập tác chiến):**  
> 1. **Triệt tiêu nút thắt chờ đợi:** Mỗi thành viên sở hữu **trọn gói một lát cắt nghiệp vụ khép kín** (tự làm Giao diện Frontend + tự viết Backend APIs & Logic tương ứng của phân hệ mình).  
> 2. **Giải quyết triệt để 2 điểm nghẽn lớn nhất:**  
>    * **Khánh:** Ôm trọn gói từ Giỏ hàng $\rightarrow$ Luồng Checkout $\rightarrow$ Cổng VNPAY QR $\rightarrow$ Quản lý kho thân máy Serial & Gán Serial FIFO xuất kho. Khánh tự chủ 100% luồng đơn hàng, không cần chờ Đại!  
>    * **Huy:** Tự viết Backend API Bộ lọc đa chiều & Thuật toán so sánh, không cần chờ Khánh viết API lọc!  
>    * **Đại:** Chuyên trách Admin Portal (BI Analytics, Chart.js, Phân quyền Admin), Cổng bảo hành công khai và Quản lý chất lượng QA/QC (150+ Test Cases, Load Testing).  
>    * **Ninh:** Trọn gói Trải nghiệm mua sắm & Khách hàng (Chi tiết SKU, Đánh giá chính chủ, Cổng theo dõi giao hỏa tốc 2H, VAT PDF).  
>    * **Kỳ (Nhóm trưởng):** Giữ nguyên phân hệ độc lập (Trang chủ E-Commerce, Header/Mega Menu 5 cột, Trợ lý ảo AI tư vấn Gemini Flash API).  

---

## 1. BẢNG TIẾN ĐỘ TỔNG QUAN 5 THÀNH VIÊN (MÔ HÌNH TỰ CHỦ)

| STT | Họ và Tên | MSSV | Vai Trò Chính | Lát Cắt Nghiệp Vụ Tự Chủ (Vertical Slice) | Màn Hình Sở Hữu | Đã Xong (`[x]`) | Chưa Xong (`[ ]`) | Tỷ Lệ Thực Tế |
|:---:|:---|:---:|:---|:---|:---:|:---:|:---:|:---:|
| **1** | **Nguyễn Văn Kỳ** | 28210245382 | **Scrum Master & Lead UI** | Phân hệ 1: Trang chủ & AI Chatbot Gemini | `UI_01`, `UI_02`, `UI_03` | **11 / 15** | 4 Tasks | **73.3%** 🟩🟩🟩🟩⬜ |
| **2** | **Võ Đình Huy** | 28211146655 | **Tech Lead & Hardware Fullstack** | Phân hệ 2: Bộ lọc phần cứng đa chiều & So sánh | `UI_04`, `UI_05`, `UI_06` | **7 / 14** | 7 Tasks | **50.0%** 🟩🟩🟩⬜⬜ |
| **3** | **Lê Quốc Khánh** | 28211101068 | **Backend Lead & Order Fulfillment** | Phân hệ 3: Giỏ hàng, VNPAY QR, Kho Serial & Đơn | `UI_07`, `UI_08`, `UI_09` | **15 / 15** | 0 Tasks | **100%** 🟩🟩🟩🟩🟩 |
| **4** | **Phạm Tiến Ninh** | 28211102177 | **Frontend Specialist & Customer Portal** | Phân hệ 4: Chi tiết SKU, Đánh giá & Tracking 2H | `UI_10`, `UI_11`, `UI_12` | **7 / 15** | 8 Tasks | **46.7%** 🟩🟩⬜⬜⬜ |
| **5** | **Dương Văn Trọng Đại** | 27211243920 | **QA Lead & Admin BI Analytics** | Phân hệ 5: Admin BI, Bảo hành & QA/QC toàn diện | `UI_13`, `UI_14`, `UI_15` | **8 / 15** | 7 Tasks | **53.3%** 🟩🟩🟩⬜⬜ |
| **TỔNG** | **CẢ NHÓM 1** | **5 Thành viên** | **Toàn diện hệ thống TechMart AI** | **5 Phân hệ độc lập khép kín** | **15 Màn hình UI** | **41 / 74** | **33 Tasks** | **55.4%** |

---

## 2. BẢNG PHÂN CHIA NHIỆM VỤ TỰ CHỦ CHI TIẾT THEO TỪNG THÀNH VIÊN

---

### 👤 THÀNH VIÊN 1: NGUYỄN VĂN KỲ (Nhóm trưởng / Scrum Master & Lead UI)
* **MSSV:** 28210245382 | **Email:** nguyenvanky20005@gmail.com
* **Phân hệ sở hữu:** Phân hệ 1 (Trang chủ E-Commerce, Header/Mega Menu & Trợ lý ảo AI tư vấn cấu hình)
* **Màn hình giao diện sở hữu:** `UI_01` (Trang chủ), `UI_02` (Widget Chat AI), `UI_03` (Header & Mega Menu 5 cột)
* **Mức độ độc lập:** **Độc lập 100%**, tự chủ Frontend + Tích hợp API Gemini Flash, không phụ thuộc backend nội bộ.

| Mã Task | Phân Loại | Tên Công Việc Chi Tiết | Màn Hình / Phạm Vi | File Bàn Giao / Deliverable | Trạng Thái |
|:---:|:---:|:---|:---:|:---|:---:|
| `TASK-1.01` | **Quản trị** | Khởi tạo GitLab Repository (`fe_nhom1`, `be_nhom1`) & phân quyền cho 5 thành viên | Dự án | GitLab Repositories | `[x]` Đã xong |
| `TASK-1.02` | **Tài liệu** | Soạn thảo Đề xuất dự án (*Project Proposal - CS445/SE_01*) | Dự án | `0125_CS445_SE_01_Product Proposal.docx` | `[x]` Đã xong |
| `TASK-1.03` | **Tài liệu** | Xây dựng Kế hoạch dự án (*Project Plan - SE_02*) và phân chia 6 Sprints Scrum | Dự án | `0126_CS445_SE_04-ProjectPlan.docx` | `[x]` Đã xong |
| `TASK-1.04` | **Tài liệu** | Thiết lập Danh mục Product Backlog (*SE_03*) gồm 21 hạng mục PB01-PB21 | Dự án | `0126_CS445_SE_03-ProductBacklog.docx` | `[x]` Đã xong |
| `TASK-1.05` | **Quản trị** | Tổ chức họp Daily Standup và Sprint Planning định kỳ hàng tuần | Dự án | Biên bản họp Sprint | `[x]` Đã xong |
| `TASK-1.06` | **Design** | Xây dựng Design System: Bảng màu Cyber B&W, Font Segoe UI/Inter | Hệ thống | Bộ quy chuẩn Design System | `[x]` Đã xong |
| `TASK-1.07` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_01 (Trang chủ - 17 Callouts) | `UI_01` | `Wireframe_01_TrangChu_HomePage.png` | `[x]` Đã xong |
| `TASK-1.08` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_02 (Widget Trợ lý AI - 14 Callouts) | `UI_02` | `Wireframe_02_TroLy_AI_TuVan_AIChatWidget.png` | `[x]` Đã xong |
| `TASK-1.09` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_03 (Header Mega Menu - 8 Callouts) | `UI_03` | `Wireframe_03_Header_MegaMenu_ChiTiet.png` | `[x]` Đã xong |
| `TASK-1.10` | **Setup** | Khởi tạo Project Frontend Vue 3 + Vite + TailwindCSS + Vue Router | Frontend | `NHOM1_FE_QLBTBDT/` | `[x]` Đã xong |
| `TASK-1.11` | **Giao diện** | Lập trình giao diện Trang chủ (Banner Carousel, Flash Sale đếm ngược, Best Seller) | `UI_01` | `src/components/trangchu/index.vue` | `[x]` Đã xong |
| `TASK-1.12` | **Giao diện** | Lập trình giao diện Header & Mega Menu 5 cột phân cấp kèm Auto-suggest | `UI_03` | `src/components/HeaderMegaMenu.vue` | `[ ]` Chưa xong |
| `TASK-1.13` | **Giao diện** | Lập trình giao diện Cửa sổ chat AI (Nút nổi, khung chat bong bóng, Card sản phẩm) | `UI_02` | `src/components/AIChatWidget.vue` | `[ ]` Chưa xong |
| `TASK-1.14` | **Chức năng** | Tích hợp Gemini Flash API & Prompt Engineering tư vấn cấu hình theo ngân sách | `PB21` | `src/services/geminiAiService.js` | `[ ]` Chưa xong |
| `TASK-1.15` | **Chức năng** | Tối ưu hóa tương tác bung Mega Menu trên cảm ứng & đồng bộ tìm kiếm nhanh | `UI_03` | `src/composables/useHeaderNav.js` | `[ ]` Chưa xong |

---

### 👤 THÀNH VIÊN 2: VÕ ĐÌNH HUY (Technical Lead & Hardware UI Architect)
* **MSSV:** 28211146655 | **Email:** votrongdinhhuy@gmail.com
* **Phân hệ sở hữu:** Phân hệ 2 (Danh mục sản phẩm, Bộ lọc phần cứng chuyên sâu & Bảng so sánh cấu hình)
* **Màn hình giao diện sở hữu:** `UI_04` (Danh mục & Bộ lọc), `UI_05` (Bảng so sánh cấu hình), `UI_06` (Chế độ xem List View)
* **Điểm tự chủ đột phá:** **Huy tự code cả Backend API lọc đa chiều (`ProductFilterController.php`) và thuật toán so sánh**, hoàn toàn không cần chờ Khánh viết API lọc!

| Mã Task | Phân Loại | Tên Công Việc Chi Tiết | Màn Hình / Phạm Vi | File Bàn Giao / Deliverable | Trạng Thái |
|:---:|:---:|:---|:---:|:---|:---:|
| `TASK-2.01` | **Kiến trúc** | Thiết lập kiến trúc phần mềm Client-Server và chuẩn hóa chuẩn phản hồi RESTful JSON | Hệ thống | Sơ đồ kiến trúc SAD | `[x]` Đã xong |
| `TASK-2.02` | **Tài liệu** | Soạn thảo Tài liệu Kiến trúc Hệ thống (*Software Architecture Document - SAD*) | Hệ thống | Tài liệu SAD CS445 | `[x]` Đã xong |
| `TASK-2.03` | **Kiến trúc** | Định nghĩa Ma trận thông số kỹ thuật phần cứng (CPU, GPU, RAM Bus, SSD Gen 4, Hz) | Phân hệ 2 | Ma trận Hardware Specs Matrix | `[x]` Đã xong |
| `TASK-2.04` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_04 (Danh mục & Bộ lọc - 16 Callouts) | `UI_04` | `Wireframe_04_Huy_DanhMuc_BoLocPhanCung.png` | `[x]` Đã xong |
| `TASK-2.05` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_05 (Bảng so sánh cấu hình - 14 Callouts) | `UI_05` | `Wireframe_05_Huy_SoSanhThongSoKyThuat.png` | `[x]` Đã xong |
| `TASK-2.06` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_06 (Chế độ xem List View - 7 Callouts) | `UI_06` | `Wireframe_06_Huy_ListView_BangCauHinh.png` | `[x]` Đã xong |
| `TASK-2.07` | **Tài liệu** | Chuẩn hóa tài liệu đặc tả 4 cột cho UI_04, UI_05, UI_06 trong tài liệu SE_06 | UI Docs | `0625_CS445_SE_06_User_Interface_Design_15Screens.docx` | `[x]` Đã xong |
| `TASK-2.08` | **Giao diện** | Lập trình giao diện Trang Danh mục Grid View (Lưới thẻ sản phẩm, phân trang, sort) | `UI_04` | `src/views/ProductCatalogView.vue` | `[ ]` Chưa xong |
| `TASK-2.09` | **Giao diện** | Lập trình giao diện Sidebar Bộ lọc đa chiều & Dual Slider khoảng giá 15tr-50tr | `UI_04` | `src/components/HardwareFilterSidebar.vue` | `[ ]` Chưa xong |
| `TASK-2.10` | **Giao diện** | Lập trình giao diện Chế độ xem danh sách (Hàng ngang bung bảng thông số mở rộng) | `UI_06` | `src/views/ProductListView.vue` | `[ ]` Chưa xong |
| `TASK-2.11` | **Giao diện** | Lập trình giao diện Bảng đối đầu so sánh cấu hình (Sticky Header, bảng ma trận linh kiện) | `UI_05` | `src/views/ProductCompareView.vue` | `[ ]` Chưa xong |
| `TASK-2.12` | **Chức năng** | Lập trình thuật toán tự động Highlight thông số vượt trội giữa các model máy đối đầu | `PB04` | `src/utils/hardwareCompareHelper.js` | `[ ]` Chưa xong |
| `TASK-2.13` | **Chức năng** | Tích hợp tính năng lưu danh sách so sánh vào LocalStorage và đồng bộ User | Phân hệ 2 | `src/stores/compareStore.js` | `[ ]` Chưa xong |
| `TASK-2.14` | **Chức năng** | **[Tự chủ API]** Tự viết Backend API & Tối ưu hóa truy vấn lọc đa điều kiện (*Multi-faceted Query*) dưới 200ms | `PB04` | `app/Http/Controllers/ProductFilterController.php` | `[ ]` Chưa xong |

---

### 👤 THÀNH VIÊN 3: LÊ QUỐC KHÁNH (Backend Lead & Database Architect)
* **MSSV:** 28211101068 | **Email:** khanhlequoc2004@gmail.com
* **Phân hệ sở hữu:** Phân hệ 3 (Giỏ hàng trực tuyến, Voucher khuyến mãi, Cổng thanh toán VNPAY QR, Quản lý kho Serial & Xử lý đơn hàng)
* **Màn hình giao diện sở hữu:** `UI_07` (Giỏ hàng), `UI_08` (Modal Voucher), `UI_09` (Checkout & Cổng VNPAY QR)
* **Điểm tự chủ đột phá:** **Khánh ôm trọn gói toàn bộ chu trình Đặt hàng $\rightarrow$ Thanh toán VNPAY $\rightarrow$ Kho Serial FIFO $\rightarrow$ Gán Serial vào đơn**. Tự viết Locking mechanism 15 phút, hoàn toàn không cần chờ Đại!

| Mã Task | Phân Loại | Tên Công Việc Chi Tiết | Màn Hình / Phạm Vi | File Bàn Giao / Deliverable | Trạng Thái |
|:---:|:---:|:---|:---:|:---|:---:|
| `TASK-3.01` | **CSDL** | Thiết kế mô hình ERD và mô hình vật lý PDM gồm 18 bảng chuẩn hóa 3NF | CSDL | `SoDo_Database_ERD_HoanChinh.drawio` | `[x]` Đã xong |
| `TASK-3.02` | **Tài liệu** | Soạn thảo Tài liệu Thiết kế CSDL chi tiết 18 bảng (*DDD - SE_05*) | CSDL | `0126_CS445_E_05_Database Design.docx` | `[x]` Đã xong |
| `TASK-3.03` | **CSDL** | Viết Script Migrations 18 bảng trong Laravel (Khóa ngoại, ràng buộc toàn vẹn) | CSDL | `database/migrations/*.php` (16+ files) | `[x]` Đã xong |
| `TASK-3.04` | **CSDL** | Thiết kế Seed Data: Danh mục, Thương hiệu, cấu hình laptop, 250+ Serial | CSDL | `database/seeders/*.php` | `[x]` Đã xong |
| `TASK-3.05` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_07 (Giỏ hàng trực tuyến - 15 Callouts) | `UI_07` | `Wireframe_07_Khanh_GioHang_CartView.png` | `[x]` Đã xong |
| `TASK-3.06` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_08 (Modal Voucher - 8 Callouts) | `UI_08` | `Wireframe_08_Khanh_Modal_VoucherKhuyenMai.png` | `[x]` Đã xong |
| `TASK-3.07` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_09 (Checkout & VNPAY QR - 13 Callouts) | `UI_09` | `Wireframe_09_Khanh_LuongCheckout_CongThanhToanVNPAY.png` | `[x]` Đã xong |
| `TASK-3.08` | **Tài liệu** | Chuẩn hóa tài liệu đặc tả 4 cột cho UI_07, UI_08, UI_09 trong SE_06 | UI Docs | `0625_CS445_SE_06_User_Interface_Design_15Screens.docx` | `[x]` Đã xong |
| `TASK-3.09` | **Giao diện** | Lập trình giao diện Trang Giỏ hàng trực tuyến (Bảng sản phẩm, tăng giảm +/-, card tóm tắt) | `UI_07` | `src/views/GioHangView.vue` | `[x]` Đã xong |
| `TASK-3.10` | **Giao diện** | Lập trình giao diện Modal Voucher khuyến mãi (Danh sách voucher, thanh progress bar) | `UI_08` | `src/components/ModalMaGiamGia.vue` | `[x]` Đã xong |
| `TASK-3.11` | **Giao diện** | Lập trình giao diện Luồng Checkout 3 bước & Khung mã VietQR / VNPAY QR | `UI_09` | `src/views/ThanhToanView.vue` | `[x]` Đã xong |
| `TASK-3.12` | **Chức năng** | Viết RESTful APIs quản lý Giỏ hàng (Thêm/Sửa/Xóa, kiểm tra tồn kho realtime) | `PB08`, `PB17` | `app/Http/Controllers/GioHangController.php` | `[x]` Đã xong |
| `TASK-3.13` | **Chức năng** | Viết API hạch toán đơn hàng (Tạm tính, trừ Voucher, ship 2H, thuế VAT 10%) | `PB13` | `app/Http/Controllers/HachToanDonHangController.php` | `[x]` Đã xong |
| `TASK-3.14` | **Chức năng** | Tích hợp Cổng thanh toán VietQR / VNPAY QR tạo mã QR động & Webhook IPN | `PB12` | `app/Http/Controllers/ThanhToanVnPayController.php` | `[x]` Đã xong |
| `TASK-3.15` | **Chức năng** | **[Tự chủ Kho]** Viết cơ chế Locking giữ Serial máy 15 phút & Thuật toán xuất kho FIFO gán mã Serial tự động vào đơn | `PB19` | `app/Services/KhoVaKhoaSerialService.php` | `[x]` Đã xong |

---

### 👤 THÀNH VIÊN 4: PHẠM TIẾN NINH (Frontend Specialist & Product UI Designer)
* **MSSV:** 28211102177 | **Email:** tienninhpham@gmail.com
* **Phân hệ sở hữu:** Phân hệ 4 (Chi tiết sản phẩm SKU, Đánh giá xác thực Serial & Cổng khách hàng 2H)
* **Màn hình giao diện sở hữu:** `UI_10` (Chi tiết SKU), `UI_11` (Đánh giá & Q&A), `UI_12` (Cổng khách hàng & Tracking 2H)
* **Điểm tự chủ đột phá:** **Ninh tự chủ toàn bộ trải nghiệm Khách hàng** (Đổi SKU, Gửi đánh giá, Live Tracking tài xế 2H, Tải hóa đơn VAT PDF). Chỉ cần gọi API giỏ hàng của Khánh bằng 1 dòng URL chuẩn.

| Mã Task | Phân Loại | Tên Công Việc Chi Tiết | Màn Hình / Phạm Vi | File Bàn Giao / Deliverable | Trạng Thái |
|:---:|:---:|:---|:---:|:---|:---:|
| `TASK-4.01` | **Nghiệp vụ** | Phân tích hành vi mua hàng chọn biến thể cấu hình phần cứng (RAM/SSD Matrix) | Phân hệ 4 | Báo cáo phân tích SKU | `[x]` Đã xong |
| `TASK-4.02` | **Nghiệp vụ** | Khảo sát quy trình xác thực đánh giá chất lượng (tem Serial đã mua máy thật) | Phân hệ 4 | Luồng nghiệp vụ đánh giá | `[x]` Đã xong |
| `TASK-4.03` | **Nghiệp vụ** | Xây dựng quy trình theo dõi đơn hàng vận chuyển hỏa tốc 2H có gán số thân máy | Phân hệ 4 | Sơ đồ luồng giao hỏa tốc 2H | `[x]` Đã xong |
| `TASK-4.04` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_10 (Chi tiết SKU - 15 Callouts) | `UI_10` | `Wireframe_10_Ninh_ChiTietSanPham_SKUSelector.png` | `[x]` Đã xong |
| `TASK-4.05` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_11 (Đánh giá & Q&A - 12 Callouts) | `UI_11` | `Wireframe_11_Ninh_DanhGiaReview_HoiDapKyThuat.png` | `[x]` Đã xong |
| `TASK-4.06` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_12 (Cổng khách hàng - 13 Callouts) | `UI_12` | `Wireframe_12_Ninh_CustomerPortal_TheoDoiDonHang.png` | `[x]` Đã xong |
| `TASK-4.07` | **Tài liệu** | Chuẩn hóa tài liệu đặc tả 4 cột cho UI_10, UI_11, UI_12 trong SE_06 | UI Docs | `0625_CS445_SE_06_User_Interface_Design_15Screens.docx` | `[x]` Đã xong |
| `TASK-4.08` | **Giao diện** | Lập trình giao diện Trang Chi tiết sản phẩm (Slider ảnh 360 độ, zoom vỏ máy, thông số) | `UI_10` | `src/views/ProductDetailView.vue` | `[ ]` Chưa xong |
| `TASK-4.09` | **Giao diện** | Lập trình giao diện Bộ chọn biến thể cấu hình (Nhóm chip nút chọn RAM/SSD đổi giá) | `UI_10` | `src/components/SkuSelector.vue` | `[ ]` Chưa xong |
| `TASK-4.10` | **Giao diện** | Lập trình giao diện Khối Đánh giá & Hỏi đáp kỹ thuật (Bộ lọc sao, form gửi ảnh unbox) | `UI_11` | `src/components/ProductReviews.vue` | `[ ]` Chưa xong |
| `TASK-4.11` | **Giao diện** | Lập trình giao diện Cổng khách hàng (Hồ sơ người dùng, đơn mua, Stepper 5 bước) | `UI_12` | `src/views/CustomerPortalView.vue` | `[ ]` Chưa xong |
| `TASK-4.12` | **Chức năng** | Lập trình logic chuyển đổi SKU tính lại giá và cập nhật tồn kho tức thì | `PB06` | `src/composables/useSkuSelector.js` | `[ ]` Chưa xong |
| `TASK-4.13` | **Chức năng** | Viết API & Xử lý đánh giá sản phẩm có xác thực mã Serial máy chính hãng | Phân hệ 4 | `app/Http/Controllers/ReviewVerificationController.php` | `[ ]` Chưa xong |
| `TASK-4.14` | **Chức năng** | Tích hợp Leaflet Map hiển thị Live Tracking mô phỏng vị trí tài xế giao hỏa tốc 2H | `PB09`, `UI_12` | `src/components/LiveTrackingMap.vue` | `[ ]` Chưa xong |
| `TASK-4.15` | **Chức năng** | Lập trình tính năng tải file hóa đơn giá trị gia tăng (VAT PDF) từ trang đơn mua | Phân hệ 4 | `app/Http/Controllers/VatInvoicePdfController.php` | `[ ]` Chưa xong |

---

### 👤 THÀNH VIÊN 5: DƯƠNG VĂN TRỌNG ĐẠI (QA / Tester Lead & System Admin Specialist)
* **MSSV:** 27211243920 | **Email:** trongdaiduongvan@gmail.com
* **Phân hệ sở hữu:** Phân hệ 5 (Admin Analytics Dashboard, Quản lý Cây danh mục / Thương hiệu, Cổng tra cứu bảo hành & QA/QC toàn diện)
* **Màn hình giao diện sở hữu:** `UI_13` (Admin BI), `UI_14` (Quản lý Danh mục & Thương hiệu Admin), `UI_15` (Cổng tra cứu bảo hành)
* **Điểm tự chủ đột phá:** **Đại được giải phóng khỏi logic kho Serial phức tạp**, toàn tâm toàn ý làm chủ **Admin BI Analytics, Quản lý danh mục & Cổng bảo hành công khai**, đồng thời đóng vai trò "chốt chặn" kiểm thử chất lượng toàn hệ thống.

| Mã Task | Phân Loại | Tên Công Việc Chi Tiết | Màn Hình / Phạm Vi | File Bàn Giao / Deliverable | Trạng Thái |
|:---:|:---:|:---|:---:|:---|:---:|
| `TASK-5.01` | **Kiểm thử** | Soạn thảo Kế hoạch Kiểm thử Hệ thống tổng thể (*Master Test Plan*) | Kiểm thử | `MasterTestPlan.docx` | `[x]` Đã xong |
| `TASK-5.02` | **Kiểm thử** | Thiết lập Ma trận kiểm thử (*Test Matrix*) và phân loại Test Cases theo độ ưu tiên | Kiểm thử | Bảng Test Matrix | `[x]` Đã xong |
| `TASK-5.03` | **Kiểm thử** | Viết 150+ Test Cases bao quát chức năng, bảo mật và luồng thanh toán | Kiểm thử | Tài liệu 150+ Test Cases | `[x]` Đã xong |
| `TASK-5.04` | **Kiểm thử** | Kiểm tra tính nhất quán giữa hình vẽ Wireframe và Bảng đặc tả chi tiết trong SE_06 | UI Docs | Báo cáo Audit SE_06 | `[x]` Đã xong |
| `TASK-5.05` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_13 (Admin Dashboard BI - 14 Callouts) | `UI_13` | `Wireframe_13_Dai_AdminDashboard_BIAnalytics.png` | `[x]` Đã xong |
| `TASK-5.06` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_14 (Quản lý Danh mục & Hãng - 13 Callouts) | `UI_14` | `Wireframe_14_Dai_QuanLyKho_SerialIMEI.png` | `[x]` Đã xong |
| `TASK-5.07` | **Wireframe** | Thiết kế Wireframe B&W & Bảng đặc tả UI_15 (Cổng tra cứu bảo hành - 11 Callouts) | `UI_15` | `Wireframe_15_Dai_TraCuuBaoHanh_SerialIMEI.png` | `[x]` Đã xong |
| `TASK-5.08` | **Tài liệu** | Chuẩn hóa tài liệu đặc tả 4 cột cho UI_13, UI_14, UI_15 trong SE_06 | UI Docs | `0625_CS445_SE_06_User_Interface_Design_15Screens.docx` | `[x]` Đã xong |
| `TASK-5.09` | **Giao diện** | Lập trình giao diện Tổng quan quản trị Admin (Sidebar + Topbar, 4 Card KPI) | `UI_13` | `src/views/admin/AdminDashboardView.vue` | `[ ]` Chưa xong |
| `TASK-5.10` | **Giao diện** | Lập trình giao diện Quản lý Cây danh mục ngành hàng & Thương hiệu thiết bị | `UI_14` | `src/views/admin/CategoryBrandManagerView.vue` | `[ ]` Chưa xong |
| `TASK-5.11` | **Giao diện** | Lập trình giao diện Cổng tra cứu bảo hành điện tử công khai theo Serial/IMEI | `UI_15` | `src/views/PublicWarrantyLookupView.vue` | `[ ]` Chưa xong |
| `TASK-5.12` | **Chức năng** | Tích hợp thư viện Chart.js hiển thị biểu đồ doanh thu theo ngày và cơ cấu hàng | `PB20` | `src/components/admin/RevenueChart.vue` | `[ ]` Chưa xong |
| `TASK-5.13` | **Chức năng** | Viết CRUD APIs Quản lý Danh mục (`PB14`) & Thương hiệu thiết bị điện tử (`PB15`) | `PB14`, `PB15` | `app/Http/Controllers/CategoryBrandController.php` | `[ ]` Chưa xong |
| `TASK-5.14` | **Chức năng** | Xây dựng API và logic tra cứu trạng thái bảo hành điện tử công khai theo Serial | Phân hệ 5 | `app/Http/Controllers/WarrantyLookupController.php` | `[ ]` Chưa xong |
| `TASK-5.15` | **Kiểm thử** | Thực hiện kiểm thử chịu tải API (Load Testing) và kiểm thử Responsive trên di động | Toàn bộ | Báo cáo Test Execution Report | `[ ]` Chưa xong |

---

## 3. CHECKLIST MA TRẬN 15 MÀN HÌNH WIREFRAME (ĐÃ BÀN GIAO 100%)

- [x] **UI_01:** Trang chủ E-Commerce Thiết Bị Điện Tử (Kỳ) -> `Wireframe_01_TrangChu_HomePage.png` (17 Callouts)
- [x] **UI_02:** Widget Trợ lý ảo AI tư vấn cấu hình (Kỳ) -> `Wireframe_02_TroLy_AI_TuVan_AIChatWidget.png` (14 Callouts)
- [x] **UI_03:** Header điều hướng & Mega Menu 5 phân cấp (Kỳ) -> `Wireframe_03_Header_MegaMenu_ChiTiet.png` (8 Callouts)
- [x] **UI_04:** Danh mục sản phẩm & Sidebar bộ lọc phần cứng (Huy) -> `Wireframe_04_Huy_DanhMuc_BoLocPhanCung.png` (16 Callouts)
- [x] **UI_05:** Bảng đối đầu so sánh cấu hình kỹ thuật (Huy) -> `Wireframe_05_Huy_SoSanhThongSoKyThuat.png` (14 Callouts)
- [x] **UI_06:** Chế độ xem danh sách (List View) & Cấu hình nhanh (Huy) -> `Wireframe_06_Huy_ListView_BangCauHinh.png` (7 Callouts)
- [x] **UI_07:** Giỏ hàng trực tuyến & Hạch toán đơn hàng (Khánh) -> `Wireframe_07_Khanh_GioHang_CartView.png` (15 Callouts)
- [x] **UI_08:** Modal chọn Voucher khuyến mãi & Tiến trình (Khánh) -> `Wireframe_08_Khanh_Modal_VoucherKhuyenMai.png` (8 Callouts)
- [x] **UI_09:** Luồng Checkout 3 bước & Cổng VNPAY QR (Khánh) -> `Wireframe_09_Khanh_LuongCheckout_CongThanhToanVNPAY.png` (13 Callouts)
- [x] **UI_10:** Chi tiết sản phẩm & Bộ chọn cấu hình SKU (Ninh) -> `Wireframe_10_Ninh_ChiTietSanPham_SKUSelector.png` (15 Callouts)
- [x] **UI_11:** Khối Đánh giá sản phẩm & Hỏi đáp kỹ thuật (Ninh) -> `Wireframe_11_Ninh_DanhGiaReview_HoiDapKyThuat.png` (12 Callouts)
- [x] **UI_12:** Cổng khách hàng & Theo dõi đơn hàng Realtime 2H (Ninh) -> `Wireframe_12_Ninh_CustomerPortal_TheoDoiDonHang.png` (13 Callouts)
- [x] **UI_13:** Bảng điều khiển quản trị (Admin Dashboard BI) (Đại) -> `Wireframe_13_Dai_AdminDashboard_BIAnalytics.png` (14 Callouts)
- [x] **UI_14:** Quản lý Danh mục & Thương hiệu Admin (Đại) -> `Wireframe_14_Dai_QuanLyKho_SerialIMEI.png` (13 Callouts)
- [x] **UI_15:** Cổng tra cứu bảo hành điện tử công khai Serial/IMEI (Đại) -> `Wireframe_15_Dai_TraCuuBaoHanh_SerialIMEI.png` (11 Callouts)

---

## 4. CHECKLIST THIẾT KẾ CƠ SỞ DỮ LIỆU (DATABASE SCHEMA - 18 BẢNG)

- [x] **Bảng 01:** `roles` (Phân quyền người dùng: Customer, Admin, Warehouse, Shipper)
- [x] **Bảng 02:** `users` (Tài khoản người dùng, email, mật khẩu băm, hạng VIP)
- [x] **Bảng 03:** `user_addresses` (Sổ địa chỉ giao hàng của khách)
- [x] **Bảng 04:** `categories` (Cây danh mục ngành hàng công nghệ)
- [x] **Bảng 05:** `brands` (Thương hiệu sản xuất: Apple, ASUS, Dell, MSI...)
- [x] **Bảng 06:** `products` (Thông tin tổng quát sản phẩm, bảo hành gốc)
- [x] **Bảng 07:** `product_specifications` (Chi tiết thông số CPU, RAM, GPU, SSD, Màn hình Hz)
- [x] **Bảng 08:** `product_variants` (SKU biến thể cấu hình phần cứng cụ thể và đơn giá)
- [x] **Bảng 09:** `product_images` (Album ảnh 360 độ góc chụp sản phẩm)
- [x] **Bảng 10:** `product_serials` (Quản lý từng mã Serial/IMEI vật lý duy nhất)
- [x] **Bảng 11:** `orders` (Đơn đặt hàng, địa chỉ, phương thức vận chuyển hỏa tốc)
- [x] **Bảng 12:** `order_items` (Chi tiết các mặt hàng trong đơn)
- [x] **Bảng 13:** `payments` (Lịch sử giao dịch thanh toán cổng VNPAY/PayOS)
- [x] **Bảng 14:** `vouchers` (Mã giảm giá và điều kiện áp dụng)
- [x] **Bảng 15:** `reviews` (Đánh giá kèm ảnh unbox và xác thực mã Serial máy)
- [x] **Bảng 16:** `ai_chat_sessions` (Phiên trò chuyện với Trợ lý AI)
- [x] **Bảng 17:** `ai_chat_messages` (Nội dung chat và card máy đề xuất)
- [x] **Bảng 18:** `warranties` & `maintenance_logs` (Bảo hành điện tử 24T và nhật ký bảo dưỡng)

---

## 5. CHECKLIST TIẾN ĐỘ THEO 6 SPRINTS SCRUM

- [x] **Sprint 1 (24/10 - 31/10/2026):** Khởi tạo dự án, Project Proposal, Project Plan, User Stories, Product Backlog.
- [x] **Sprint 2 (01/11 - 07/11/2026):** Thiết kế Kiến trúc hệ thống, CSDL 18 bảng, 15 Wireframe UI có đánh số Callout, Tài liệu UIDD.
- [ ] **Sprint 3 (08/11 - 15/11/2026):** Phát triển Core Backend APIs, Tích hợp VNPAY QR, Gemini Flash API, Quản lý kho Serial FIFO.
- [ ] **Sprint 4 (16/11 - 23/11/2026):** Hoàn thiện kết nối Frontend Vue.js với Backend APIs cho toàn bộ 15 màn hình.
- [ ] **Sprint 5 (24/11 - 05/12/2026):** Thực hiện 150+ Test Cases QA/QC, Kiểm thử chịu tải, Vá lỗi bảo mật.
- [ ] **Sprint 6 (06/12 - 24/12/2026):** Đóng gói sản phẩm, Viết Báo cáo tổng kết đồ án, Báo cáo nghiệm thu với GVHD.

---

### Ký Duyệt Nghiệm Thu Bảng Phân Công (Nhóm 1)

| Scrum Master | Technical Lead | Backend Lead | Frontend Specialist | QA / Tester Lead |
|:---:|:---:|:---:|:---:|:---:|
| `[x] Đã ký duyệt` | `[x] Đã ký duyệt` | `[x] Đã ký duyệt` | `[x] Đã ký duyệt` | `[x] Đã ký duyệt` |
| **Nguyễn Văn Kỳ** | **Võ Đình Huy** | **Lê Quốc Khánh** | **Phạm Tiến Ninh** | **Dương Văn Trọng Đại** |
