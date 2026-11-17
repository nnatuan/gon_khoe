/*
 Navicat Premium Dump SQL

 Source Server         : ANH TUAN
 Source Server Type    : MySQL
 Source Server Version : 100137 (10.1.37-MariaDB)
 Source Host           : localhost:3306
 Source Schema         : gon_khoe

 Target Server Type    : MySQL
 Target Server Version : 100137 (10.1.37-MariaDB)
 File Encoding         : 65001

 Date: 02/11/2026 14:59:27
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for gon_khoe_tarticle
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tarticle`;
CREATE TABLE `gon_khoe_tarticle`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_type` int NULL DEFAULT NULL,
  `ctitle` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(400) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `eng_ctitle` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `alwcmt` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cshort_content` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `eng_cshort_content` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `ccontent` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `eng_ccontent` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `cimage_thumb` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctype` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cishome` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cno_delete` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `dtime02` time NULL DEFAULT NULL,
  `dtime01` time NULL DEFAULT NULL,
  `cproduct` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 48 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tarticle
-- ----------------------------
INSERT INTO `gon_khoe_tarticle` VALUES (1, 1, 'Giới thiệu', '', '', '', '', '', '\r\n<p>Updating...</p>\r\n<script data-ts=\"1793170395446\" src=\"https://cdn.n1ed.com/widgets.js?apiKey=FLMNFLMN\"></script>\r\n', '', '', NULL, 1, NULL, NULL, '', '', 748, 1, '2012-11-02', '2026-10-28', '21:51:01', '01:48:02', NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (2, NULL, 'Khuyến mãi', 'Khuyến mãi', '', '', '<p>Khuyến m&atilde;i</p>\n', '', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc nec auctor leo. In magna felis, efficitur nec ipsum nec, tempor pellentesque lacus. Vivamus lobortis pellentesque enim. Aliquam commodo ligula in metus sagittis, nec efficitur nisi mollis. Nam nec rutrum tellus, ac dapibus erat. Proin ligula ipsum, malesuada in nisl eu, vestibulum aliquam diam. Nunc at neque porttitor, posuere nunc sed, maximus quam. Nam volutpat nisi quis vulputate rutrum. Fusce in mollis diam. Cras mattis interdum mi, non suscipit enim malesuada ut. Proin dui elit, lobortis ut pharetra in, mollis nec metus. Vestibulum eget dolor sit amet ipsum porta commodo ut a velit. Nulla sollicitudin rhoncus mattis. Maecenas cursus, neque nec semper rutrum, tortor felis volutpat lectus, nec feugiat urna ante vitae ligula.</p>\n\n<p>In ut risus eget ligula sagittis luctus ut posuere nisl. Curabitur et luctus lacus, nec fermentum leo. Nunc pharetra purus eu velit semper posuere. Sed convallis sollicitudin ligula, ac condimentum nibh mollis sed. In sagittis libero a tellus vehicula laoreet. Duis turpis diam, congue non ante quis, viverra auctor justo. Donec elementum purus id viverra convallis. Duis ac sagittis lorem. Curabitur sit amet lacus ut dui feugiat mollis.</p>\n\n<p>Maecenas in dolor vitae magna laoreet tempus. In nec porta tellus, eget blandit augue. Phasellus gravida tellus at egestas hendrerit. Praesent hendrerit cursus felis eget posuere. Aliquam tempus, dui eu aliquet convallis, tellus sapien egestas elit, in viverra sapien libero at purus. Vestibulum non blandit metus, et iaculis leo. Nulla mollis sit amet dui ac semper. Nullam feugiat dapibus odio vel convallis. Fusce congue magna sit amet mi tincidunt, sed ornare nibh venenatis. Fusce ornare, sem ac sagittis rutrum, dui sem aliquet ante, ornare condimentum arcu odio in dui. Aenean tempor metus vel lacus imperdiet maximus. Nunc egestas risus non malesuada lacinia.</p>\n\n<p>Maecenas pulvinar dui justo, in sagittis metus mattis dictum. Mauris semper quam id sagittis pretium. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Sed velit est, luctus at tellus non, iaculis volutpat nisi. Interdum et malesuada fames ac ante ipsum primis in faucibus. Maecenas id nunc nibh. Maecenas ipsum lorem, tincidunt vitae commodo et, ornare in quam. Ut ultricies odio metus, sed varius nisl maximus sit amet. Vestibulum id elementum ipsum, eget euismod quam. Nulla aliquam nisi tincidunt sollicitudin lacinia. Donec ut ipsum et quam elementum imperdiet in et lectus. Proin tempor nulla at ligula pulvinar, sit amet consequat mauris molestie. Duis nec lectus eget ligula bibendum rutrum vitae eget lectus. Quisque maximus odio eget turpis pharetra, ut sodales mauris sollicitudin. Suspendisse quis leo eget dolor sagittis viverra. Morbi tortor purus, facilisis eget cursus id, egestas vulputate dui.</p>\n', '', '', '1', 0, NULL, NULL, '', '', 748, 1, '2014-10-12', '2018-12-03', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (29, NULL, 'Hướng dẫn mua hàng', '', '', '', '', '', '\r\n<h2>Hướng dẫn mua hàng</h2>\r\n\r\n<h3>Cách 1:&nbsp;</h3>\r\n\r\n<p>Nếu bạn&nbsp;cần chúng tôi tư vấn, hoặc muốn đặt mua sản phẩm nào, bạn có thể gọi vào <strong>1900 96 96 82.</strong><em>&nbsp;Chúng tôi sẽ phục vụ bạn từ 9h đến 22h hàng ngày (kể cả ngày lễ, và chủ nhật).</em></p>\r\n\r\n<h3>Cách 2:&nbsp;</h3>\r\n\r\n<p><strong>Bước 1: Tìm kiếm và lựa chọn sản phẩm</strong></p>\r\n\r\n<p>- Để tìm kiếm sản phẩm bạn đang cần nhanh nhất rất đơn giản bạn hãy điền thông tin muốn tìm vào thanh tìm kiếm website sẽ liệt kê danh sách sản phẩm hiện có đến bạn.</p>\r\n\r\n<p><img alt=\"Hướng dẫn mua hàng\" src=\"/fileman/Uploads/Documents/mh_01.png\"></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>Bước 2:&nbsp;&nbsp;&nbsp;&nbsp;Xem thông tin sản phẩm và quyết định mua</strong></p>\r\n\r\n<p>Sau khi tìm kiếm danh sách hàng hóa được liệt kê bạn chỉ cần chọn sản phẩm muốn mua để xem chi tiết nhé.</p>\r\n\r\n<p><img alt=\"danh sách hàng tìm kiếm\" src=\"/fileman/Uploads/Documents/mh_02.png\">&nbsp;</p>\r\n\r\n<p>Bạn&nbsp;hãy nhấn vào nút \"Đặt hàng\"&nbsp; bên&nbsp;cạnh để đưa sản phẩm vào giỏ hàng.&nbsp;</p>\r\n\r\n<p><img alt=\"\" src=\"/fileman/Uploads/Documents/mh_03.png\"></p>\r\n\r\n<p>Sau khi đã chọn mua được một sản phẩm, màn hình sẽ hiển thị danh sách sản phẩm đã chọn mua chứa các sản phẩm mà bạn&nbsp;đã chọn cùng với thông tin về giá bán, số lượng&nbsp;đặt mua&nbsp;và tổng số tiền phải thanh toán.</p>\r\n\r\n<p><strong>Bước 3:&nbsp; Xem lại giỏ hàng</strong></p>\r\n\r\n<p>Bạn&nbsp;có thể sửa đổi lại danh sách sản phẩm trong&nbsp;giỏ hàng của mình&nbsp;bằng cách nhấp vào \"Giỏ Hàng\" .</p>\r\n\r\n<p><img alt=\"\" src=\"/fileman/Uploads/Documents/mh_04.png\"></p>\r\n\r\n<p>Ngoài ra bạn có thể tiếp tục mua sản phẩm khác để thêm vào giỏ hàng nhé.</p>\r\n\r\n<p><strong>Bước 4:&nbsp; Đặt hàng</strong></p>\r\n\r\n<p>Sau cùng chỉ cần điền đầy đủ thông tin liên hệ và xác nhận là bạn đã hoàn thành các bước mua hàng. Nhân viên shop sẽ liên hệ để giao hàng theo địa chỉ bạn đã gửi về.<img alt=\"\" src=\"/fileman/Uploads/Documents/mh05.png\"></p>\r\n\r\n<p>Cám ơn bạn đã quan tâm dịch vụ Gọn Khoẻ by Qcare!</p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2018-12-03', '2024-08-08', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (28, NULL, 'Bảng giá', '', '', '', '<p>Bảng gi&aacute;</p>\n', '', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc nec auctor leo. In magna felis, efficitur nec ipsum nec, tempor pellentesque lacus. Vivamus lobortis pellentesque enim. Aliquam commodo ligula in metus sagittis, nec efficitur nisi mollis. Nam nec rutrum tellus, ac dapibus erat. Proin ligula ipsum, malesuada in nisl eu, vestibulum aliquam diam. Nunc at neque porttitor, posuere nunc sed, maximus quam. Nam volutpat nisi quis vulputate rutrum. Fusce in mollis diam. Cras mattis interdum mi, non suscipit enim malesuada ut. Proin dui elit, lobortis ut pharetra in, mollis nec metus. Vestibulum eget dolor sit amet ipsum porta commodo ut a velit. Nulla sollicitudin rhoncus mattis. Maecenas cursus, neque nec semper rutrum, tortor felis volutpat lectus, nec feugiat urna ante vitae ligula.</p>\n\n<p>In ut risus eget ligula sagittis luctus ut posuere nisl. Curabitur et luctus lacus, nec fermentum leo. Nunc pharetra purus eu velit semper posuere. Sed convallis sollicitudin ligula, ac condimentum nibh mollis sed. In sagittis libero a tellus vehicula laoreet. Duis turpis diam, congue non ante quis, viverra auctor justo. Donec elementum purus id viverra convallis. Duis ac sagittis lorem. Curabitur sit amet lacus ut dui feugiat mollis.</p>\n\n<p>Maecenas in dolor vitae magna laoreet tempus. In nec porta tellus, eget blandit augue. Phasellus gravida tellus at egestas hendrerit. Praesent hendrerit cursus felis eget posuere. Aliquam tempus, dui eu aliquet convallis, tellus sapien egestas elit, in viverra sapien libero at purus. Vestibulum non blandit metus, et iaculis leo. Nulla mollis sit amet dui ac semper. Nullam feugiat dapibus odio vel convallis. Fusce congue magna sit amet mi tincidunt, sed ornare nibh venenatis. Fusce ornare, sem ac sagittis rutrum, dui sem aliquet ante, ornare condimentum arcu odio in dui. Aenean tempor metus vel lacus imperdiet maximus. Nunc egestas risus non malesuada lacinia.</p>\n\n<p>Maecenas pulvinar dui justo, in sagittis metus mattis dictum. Mauris semper quam id sagittis pretium. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Sed velit est, luctus at tellus non, iaculis volutpat nisi. Interdum et malesuada fames ac ante ipsum primis in faucibus. Maecenas id nunc nibh. Maecenas ipsum lorem, tincidunt vitae commodo et, ornare in quam. Ut ultricies odio metus, sed varius nisl maximus sit amet. Vestibulum id elementum ipsum, eget euismod quam. Nulla aliquam nisi tincidunt sollicitudin lacinia. Donec ut ipsum et quam elementum imperdiet in et lectus. Proin tempor nulla at ligula pulvinar, sit amet consequat mauris molestie. Duis nec lectus eget ligula bibendum rutrum vitae eget lectus. Quisque maximus odio eget turpis pharetra, ut sodales mauris sollicitudin. Suspendisse quis leo eget dolor sagittis viverra. Morbi tortor purus, facilisis eget cursus id, egestas vulputate dui.</p>\n', '', '', '1', 0, NULL, NULL, '', NULL, 1, 1, '2017-01-03', '2017-01-03', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (23, NULL, 'Tuyển dụng', '', '', '', '', '', '\r\n<p>Updating...</p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2016-12-30', '2024-08-08', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (30, NULL, 'Chính sách đổi trả', '', '', '', '', '', '\r\n<p>Updating...</p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2018-12-03', '2024-08-07', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (31, NULL, 'Chính sách bảo mật', '', '', '', '', '', '\r\n<h2>CHÍNH SÁCH BẢO MẬT THÔNG TIN</h2>\r\n\r\n<p>Việc thu thập dữ liệu chủ yếu trên website bao gồm: họ tên, email, điện thoại, địa chỉ khách hàng trong mục liên hệ. Đây là các thông tin mà chúng tôi cần thành viên cung cấp bắt buộc khi gửi thông tin nhờ tư vấn hay muốn mua sản phẩm và để chúng tôi liên hệ xác nhận lại với khách hàng trên website nhằm đảm bảo quyền lợi cho cho người tiêu dùng.&nbsp;<br font-size:=\"\" segoe=\"\">\r\nCác thành viên sẽ tự chịu trách nhiệm về bảo mật và lưu giữ mọi hoạt động sử dụng dịch vụ dưới thông tin mà mình cung cấp và hộp thư điện tử của mình. Ngoài ra, thành viên có trách nhiệm thông báo kịp thời cho webiste chúng tôi về những hành vi sử dụng trái phép, lạm dụng, vi phạm bảo mật, lưu giữ tên đăng ký và mật khẩu của bên thứ ba để có biện pháp giải quyết phù hợp.&nbsp;<br font-size:=\"\" segoe=\"\">\r\n<br font-size:=\"\" segoe=\"\">\r\n<strong>PHẠM VI SỬ DỤNG THÔNG TIN</strong><br font-size:=\"\" segoe=\"\">\r\nChúng tôi sử dụng thông tin thành viên cung cấp để:<br font-size:=\"\" segoe=\"\">\r\n- Liên hệ xác nhận đơn hàng và giao hàng cho thành viên khi nhận được yêu cầu từ thành viên;<br font-size:=\"\" segoe=\"\">\r\n- Cung cấp thông tin về sản phẩm đến khách hàng nếu có yêu cầu từ khách hàng;<br font-size:=\"\" segoe=\"\">\r\n- Gửi email tiếp thị, khuyến mại về hàng hóa do chúng tôi bán;<br font-size:=\"\" segoe=\"\">\r\n- Gửi các thông báo về các hoạt động trên website<br font-size:=\"\" segoe=\"\">\r\n- Liên lạc và giải quyết với người dùng trong những trường hợp đặc biệt;<br font-size:=\"\" segoe=\"\">\r\n- Không sử dụng thông tin cá nhân của người dùng ngoài mục đích xác nhận và liên hệ có liên quan đến giao dịch&nbsp;<br font-size:=\"\" segoe=\"\">\r\n- Khi có yêu cầu của cơ quan tư pháp bao gồm: Viện kiểm sát, tòa án, cơ quan công an điều tra liên quan đến hành vi vi phạm pháp luật nào đó của khách hàng.&nbsp;<br font-size:=\"\" segoe=\"\">\r\n<br font-size:=\"\" segoe=\"\">\r\n<strong>THỜI GIAN LƯU TRỮ THÔNG TIN&nbsp;</strong><br font-size:=\"\" segoe=\"\">\r\nDữ liệu cá nhân của thành viên sẽ được lưu trữ cho đến khi có yêu cầu ban quản trị hủy bỏ. Còn lại trong mọi trường hợp thông tin cá nhân thành viên sẽ được bảo mật trên máy chủ của chúng tôi&nbsp;<br font-size:=\"\" segoe=\"\">\r\n<br font-size:=\"\" segoe=\"\">\r\n<strong>NHỮNG NGƯỜI HOẶC TỔ CHỨC CÓ THỂ ĐƯỢC TIẾP CẬN VỚI THÔNG TIN CÁ NHÂN</strong><br font-size:=\"\" segoe=\"\">\r\nĐối tượng được tiếp cận với thông tin cá nhân của khách hàng thuộc một trong những trường hợp sau:<br font-size:=\"\" segoe=\"\">\r\n- Nhân viên của công ty&nbsp;<br font-size:=\"\" segoe=\"\">\r\n- Các đối tác có ký hợp động thực hiện 1 phần dịch vụ của Công Ty. Các đối tác này sẽ nhận được những thông tin theo thỏa thuận hợp đồng (có thể 1 phần hoặc toàn bộ thông tin tuy theo điều khoản hợp đồng) để tiến hành hỗ trợ người dùng sử dụng dịch vụ do Công ty cung cấp.<br font-size:=\"\" segoe=\"\">\r\n<br font-size:=\"\" segoe=\"\">\r\n<strong>ĐỊA CHỈ CỦA ĐƠN VỊ THU THẬP VÀ QUẢN LÝ THÔNG TIN CÁ NHÂN</strong><br font-size:=\"\" segoe=\"\">\r\n<strong>CÔNG TY TNHH QCARE - HỆ THỐNG GỌN KHOẺ BY QCARE</strong><br font-size:=\"\" segoe=\"\">\r\nĐịa chỉ: <a href=\"https://gonkhoe.vn/\" target=\"_blank\">41 Nguyễn Duy Hiệu, Phường An Khánh, TP. Thủ Đức, TP.HCM</a><br font-size:=\"\" segoe=\"\">\r\nHotline: <a href=\"tel:0353538887\" target=\"_blank\">035.353.8887</a><br font-size:=\"\" segoe=\"\">\r\nEmail:&nbsp;<a href=\"mailto:lienhe@gonkhoe.vn\" target=\"_blank\">lienhe@gonkhoe.vn</a><br font-size:=\"\" segoe=\"\">\r\n<br font-size:=\"\" segoe=\"\">\r\n<strong>PHƯƠNG TIỆN VÀ CÔNG CỤ ĐỂ NGƯỜI DÙNG TIẾP CẬN VÀ CHỈNH SỬA DỮ LIỆU CÁ NHÂN CỦA MÌNH</strong><br font-size:=\"\" segoe=\"\">\r\nThành viên có quyền tự kiểm tra, cập nhật, điều chỉnh hoặc hủy bỏ thông tin cá nhân của mình bằng cách liên hệ với ban quản trị website thực hiện việc này.<br font-size:=\"\" segoe=\"\">\r\nThành viên có quyền gửi khiếu nại về nội dung bảo mật thông tin đề nghị liên hệ Ban quản trị của website. Khi tiếp nhận những phản hồi này, chúng tôi sẽ xác nhận lại thông tin, trường hợp đúng như phản ánh của thành viên tùy theo mức độ, chúng tôi sẽ có những biện pháp xử lý kịp thời.<br font-size:=\"\" segoe=\"\">\r\n<br font-size:=\"\" segoe=\"\">\r\n<strong>CAM KẾT BẢO MẬT THÔNG TIN CÁ NHÂN KHÁCH HÀNG</strong><br font-size:=\"\" segoe=\"\">\r\nThông tin cá nhân của thành viên được cam kết bảo mật tuyệt đối theo chính sách bảo vệ thông tin cá nhân. Việc thu thập và sử dụng thông tin của mỗi thành viên chỉ được thực hiện khi có sự đồng ý của khách hàng đó trừ những trường hợp pháp luật có quy định khác.<br font-size:=\"\" segoe=\"\">\r\nKhông sử dụng, không chuyển giao, cung cấp hay tiết lộ cho bên thứ 3 nào về thông tin cá nhân của thành viên khi không có sự cho phép đồng ý từ thành viên.<br font-size:=\"\" segoe=\"\">\r\nTrong trường hợp máy chủ lưu trữ thông tin bị hacker tấn công dẫn đến mất mát dữ liệu cá nhân thành viên, chúng tôi sẽ có trách nhiệm thông báo vụ việc cho cơ quan chức năng điều tra xử lý kịp thời và thông báo cho thành viên được biết.<br font-size:=\"\" segoe=\"\">\r\nBảo mật tuyệt đối mọi thông tin giao dịch trực tuyến của thành viên bao gồm thông tin hóa đơn kế toán chứng từ số hóa&nbsp;<br font-size:=\"\" segoe=\"\">\r\nBan quản lý yêu cầu các cá nhân khi đăng ký/mua hàng phải cung cấp đầy đủ thông tin cá nhân có liên quan như: Họ và tên, địa chỉ liên lạc, email, điện thoại,…., và chịu trách nhiệm về tính pháp lý của những thông tin trên. Ban quản lý không chịu trách nhiệm cũng như không giải quyết mọi khiếu nại có liên quan đến quyền lợi của thành viên đó nếu xét thấy tất cả thông tin cá nhân của thành viên đó cung cấp khi đăng ký ban đầu là không chính xác.</p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2018-12-03', '2024-08-08', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (33, NULL, 'Chính sách giao hàng', 'Chính sách giao hàng', '', '', 'Hiện tại cửa h&agrave;ng của ch&uacute;ng t&ocirc;i đ&atilde; hỗ trợ giao h&agrave;ng tr&ecirc;n to&agrave;n quốc. D&ugrave; bạn c&oacute; ở bất kỳ nơi đ&acirc;u tr&ecirc;n l&atilde;nh thổ Việt Nam, ch&uacute;ng t&ocirc;i đều c&oacute; thể gửi h&agrave;ng trực tiếp đến tận tay của bạn.\r\n', '', '<h3 dir=\"ltr\"><strong>TH&Ocirc;NG TIN CHI TIẾT CH&Iacute;NH S&Aacute;CH GIAO H&Agrave;NG CỦA SHOP</strong></h3>\n\n<p dir=\"ltr\"><strong>Phạm vi giao h&agrave;ng</strong></p>\n\n<p dir=\"ltr\">Hiện tại cửa h&agrave;ng của ch&uacute;ng t&ocirc;i đ&atilde; hỗ trợ giao h&agrave;ng tr&ecirc;n to&agrave;n quốc. D&ugrave; bạn c&oacute; ở bất kỳ nơi đ&acirc;u tr&ecirc;n l&atilde;nh thổ Việt Nam, ch&uacute;ng t&ocirc;i đều c&oacute; thể gửi h&agrave;ng trực tiếp đến tận tay của bạn.</p>\n\n<p dir=\"ltr\"><strong>Thời gian giao h&agrave;ng</strong></p>\n\n<p dir=\"ltr\">+ Đối với kh&aacute;ch h&agrave;ng ở trung t&acirc;m c&aacute;c th&agrave;nh phố lớn như Hồ Ch&iacute; Minh - Đ&agrave; Nẵng - H&agrave; Nội thời gian giao h&agrave;ng sẽ từ 02 - 03 ng&agrave;y l&agrave;m việc.</p>\n\n<p dir=\"ltr\">+ Đối với kh&aacute;ch h&agrave;ng ở c&aacute;c tỉnh, th&agrave;nh phố c&ograve;n lại th&igrave; thời gian giao h&agrave;ng dự kiến từ 03 - 07 ng&agrave;y kể từ l&uacute;c bạn l&ecirc;n đơn h&agrave;ng.</p>\n\n<p dir=\"ltr\"><strong><u>Lưu &yacute;:</u></strong> Thời gian giao h&agrave;ng được bắt đầu t&iacute;nh sau khi đơn h&agrave;ng của qu&yacute; kh&aacute;ch được x&aacute;c nhận th&agrave;nh c&ocirc;ng bằng cuộc gọi của nh&acirc;n vi&ecirc;n chăm s&oacute;c kh&aacute;ch h&agrave;ng của ch&uacute;ng t&ocirc;i.</p>\n\n<p dir=\"ltr\"><strong>Ph&iacute; giao h&agrave;ng</strong></p>\n\n<p dir=\"ltr\">+ Đối với kh&aacute;ch h&agrave;ng ở trung t&acirc;m c&aacute;c th&agrave;nh phố lớn như Hồ Ch&iacute; Minh - Đ&agrave; Nẵng - H&agrave; Nội th&igrave; qu&yacute; kh&aacute;ch sẽ chịu ph&iacute; vận chuyển giao h&agrave;ng 30,000 đ/đơn h&agrave;ng (đ&atilde; bao gồm VAT).</p>\n\n<p dir=\"ltr\">+ C&ograve;n c&aacute;c kh&aacute;ch h&agrave;ng ở c&aacute;c tỉnh th&agrave;nh c&ograve;n lại, ch&uacute;ng t&ocirc;i sẽ dựa v&agrave;o địa điểm bạn đang sinh sống v&agrave; khối lượng đơn h&agrave;ng của bạn để t&iacute;nh ph&iacute; vận chuyển. Ph&iacute; vận chuyển n&agrave;y sẽ được ch&uacute;ng t&ocirc;i th&ocirc;ng b&aacute;o trước khi giao h&agrave;ng cho bạn.</p>\n\n<p dir=\"ltr\"><strong>Hủy đơn h&agrave;ng</strong></p>\n\n<p dir=\"ltr\">+ Đơn h&agrave;ng của bạn sẽ bị hủy nếu sau 03 lần nh&acirc;n vi&ecirc;n giao h&agrave;ng hay nh&acirc;n vi&ecirc;n chăm s&oacute;c kh&aacute;ch h&agrave;ng li&ecirc;n lạc với bạn.</p>\n\n<p dir=\"ltr\">+ Nếu bạn đ&atilde; nhận đơn h&agrave;ng nhưng kh&ocirc;ng đồng &yacute; nhận sản phẩm v&igrave; một l&yacute; do n&agrave;o đ&oacute;, th&igrave; bạn sẽ l&agrave; người trực tiếp thanh to&aacute;n tiền vận chuyển cho nh&acirc;n vi&ecirc;n giao nhận.</p>\n\n<p dir=\"ltr\">+ Nếu đơn h&agrave;ng của bạn đ&atilde; được đ&oacute;ng g&oacute;i v&agrave; chưa được gửi đi, bạn c&oacute; quyền được hủy đơn h&agrave;ng m&agrave; kh&ocirc;ng phải chịu bất cứ chi ph&iacute; ph&aacute;t sinh n&agrave;o cả.</p>\n', '', '', '1', 0, NULL, NULL, '', 'Hiện tại cửa hàng của chúng tôi đã hỗ trợ giao hàng trên toàn quốc. Dù bạn có ở bất kỳ nơi đâu trên lãnh thổ Việt Nam, chúng tôi đều có thể gửi hàng trực tiếp đến tận tay của bạn.\n\n', 1, 1, '2018-12-04', '2020-09-28', NULL, NULL, '');
INSERT INTO `gon_khoe_tarticle` VALUES (37, NULL, 'Chính sách Thanh toán của shop', '', '', '', '', '', '\r\n<h3 dir=\"ltr\"><strong>Thông tin chi tiết chính sách Thanh toán của shop</strong></h3>\r\n\r\n<p dir=\"ltr\">Hiện tại cửa hàng chúng tôi hỗ trợ 02 hình thức thanh toán, giúp bạn chủ động và thuận tiện hơn trong quá trình giao hàng:</p>\r\n\r\n<p dir=\"ltr\"><strong>Thanh toán trực tuyến trên website</strong></p>\r\n\r\n<p dir=\"ltr\">Đối với hình thức này, sau khi bạn đã tạo đơn hàng &nbsp;thành công ở trên website bạn vui lòng chuyển khoản tổng giá trị đơn hàng qua tài khoản sau đây:</p>\r\n\r\n<p dir=\"ltr\"><strong>Thông tin chuyển khoản:</strong></p>\r\n\r\n<p>-&nbsp;Ngân hàng <strong>VietcomBank</strong></p>\r\n\r\n<p>- Họ tên:&nbsp;<strong>Lương Quốc Tiến</strong></p>\r\n\r\n<p>- STK: <strong>00000000000</strong></p>\r\n\r\n<p dir=\"ltr\">&nbsp;</p>\r\n\r\n<p dir=\"ltr\"><u>Lưu ý: </u>Khi bạn chuyển khoản, vui lòng nhập mã đơn hàng của bạn tại mục “Ghi chú”.</p>\r\n\r\n<p dir=\"ltr\">Sau khi bạn đã thanh toán và chuyển khoản xong, chúng tôi sẽ giao hàng đến cho bạn theo thời gian quy định tại “Chính sách giao hàng” của chúng tôi.<br>\r\n&nbsp;</p>\r\n\r\n<p dir=\"ltr\"><strong>Thanh toán khi nhận hàng (COD - Cash On Delivery)</strong></p>\r\n\r\n<p dir=\"ltr\">Với hình thức thanh toán khi nhận hàng, bạn sẽ chỉ thanh toán khi đơn hàng đến tay của bạn và bạn chỉ cần trả đúng số tiền in trên hóa đơn. Nếu bạn thấy giá trị trên hóa đơn không chính xác, bạn vui lòng liên hệ lại ngay cho chúng tôi qua số hotline <strong>1900 96 96 82</strong></p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2018-12-19', '2024-08-08', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (45, NULL, 'Tuyển Dụng ', 'Tuyển Nhân Viên Bán Hàng ', '', '', '<p>Tuyển Dụng&nbsp;</p>\n', '', '<h2 data-hover=\"tooltip\" data-tooltip-display=\"overflow\" id=\"js_8g\">APUPI COSMETICS TUYỂN DỤNG</h2>\n\n<p data-hover=\"tooltip\" data-tooltip-display=\"overflow\"><br />\n<strong>- Vị tr&iacute;: Nh&acirc;n vi&ecirc;n b&aacute;n h&agrave;ng<i>.</i></strong><br />\n<strong>- Địa điểm l&agrave;m việc: </strong>32 Đường D2 (Nguyễn Gia Tr&iacute;), P.25, Q. B&igrave;nh Thạnh, TP.HCM<br />\n<strong>- Thời Gian L&agrave;m Việc: </strong>C&oacute; 2 ca</p>\n\n<ul>\n	<li data-hover=\"tooltip\" data-tooltip-display=\"overflow\">C&oacute; thể L&agrave;m việc xoay ca</li>\n	<li data-hover=\"tooltip\" data-tooltip-display=\"overflow\">Ca S&aacute;ng: 8h30 -17h</li>\n	<li data-hover=\"tooltip\" data-tooltip-display=\"overflow\">Ca Chiều: 14h00-22h00</li>\n</ul>\n\n<p><strong>Khi trở th&agrave;nh Nh&acirc;n vi&ecirc;n B&aacute;n H&agrave;ng Apupi Cosmetics Bạn Được g&igrave;:</strong></p>\n\n<ul>\n	<li>Lương cơ bản: 4.600.000 ca 8 tiếng.</li>\n	<li>Phụ cấp tr&aacute;ch nhiệm: 500.000.</li>\n	<li>Thưởng doanh số l&ecirc;n đến: 3.500.000.</li>\n	<li>Bao cơm trưa</li>\n	<li>Lương L&agrave;m Ngo&agrave;i Giờ.</li>\n	<li>C&oacute; Lương Th&aacute;ng 13.</li>\n	<li>Được Mua Sản Phẩm với gi&aacute; ưu đ&atilde;i cho nh&acirc;n vi&ecirc;n.</li>\n	<li>Team Building mỗi năm c&ugrave;ng&nbsp;<em loopnumber=\"152219435\" match=\"cô\">c&ocirc;</em>ng ty.</li>\n	<li>C&oacute; cơ hội thăng tiến, m&ocirc;i trường h&ograve;a đồng.</li>\n	<li>Mỗi th&aacute;ng được nghỉ 2 ng&agrave;y.</li>\n	<li>C&oacute; Lộ Tr&igrave;nh tăng Lương khi l&agrave;m l&acirc;u d&agrave;i.</li>\n</ul>\n\n<p><strong>Y&ecirc;u cầu&nbsp;<em loopnumber=\"152219435\" match=\"cô\">c&ocirc;</em>ng việc:</strong></p>\n\n<ul>\n	<li>Tự tin giao tiếp v&agrave; trao đổi tốt với kh&aacute;ch h&agrave;ng, lu&ocirc;n vui vẻ, nhiệt t&igrave;nh hướng dẫn kh&aacute;ch h&agrave;ng như người bạn th&acirc;n thiết.</li>\n	<li>Trung thực, chăm ch&iacute;, chịu học hỏi</li>\n</ul>\n\n<p><strong>Hồ sơ xin việc :</strong></p>\n\n<ul>\n	<li>CMND photo,CV</li>\n	<li>Sơ yếu l&yacute; lịch</li>\n	<li>Bằng cấp (nếu c&oacute;)</li>\n</ul>\n\n<p><br />\n<strong>MỞ CỬA TỪ 9H-22H C&Aacute;C NG&Agrave;Y TRONG TUẦN</strong></p>\n\n<ul>\n	<li>Add 1: 774 Sư Vạn Hạnh (nối d&agrave;i), P.12, Q.10, TP.HCM</li>\n	<li>Add 2: 32 D2 (Nguyễn Gia Tr&iacute;), P.25, Q. B&igrave;nh Thạnh, TP.HCM</li>\n	<li>Add 3: 140 V&otilde; Văn Ng&acirc;n, P. B&igrave;nh Thọ, TP. Thủ&nbsp;<em loopnumber=\"152219435\" match=\"đức\">Đức</em>, TP.HCM</li>\n	<li>Add 4: 398 Tân Sơn Nhì, P.Tân Sơn Nhì, Q.Tân Phú, TP.HCM</li>\n	<li>Li&ecirc;n hệ phỏng vấn: 0855 8686 33</li>\n</ul>\n', '', '', '1', 0, NULL, NULL, '', 'APUPI COSMETICS TUYỂN DỤNG', 777, 777, '2021-12-10', '2021-12-10', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (39, NULL, 'Giao Hàng và thanh toán', '', '', '', '', '', '\r\n<p>Updating...</p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2020-03-30', '2024-08-08', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (40, NULL, 'Chính sách bảo hành', '', '', '', '', '', '\r\n<p>Updating..</p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2020-03-30', '2024-08-08', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (41, NULL, 'Hướng dẫn đăng ký', '', '', '', '', '', '\r\n<p>Updating...</p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', 'b2_20201030112036.png', '1', 0, NULL, NULL, '', '', 1, 1, '2020-10-29', '2024-08-08', NULL, NULL, '');
INSERT INTO `gon_khoe_tarticle` VALUES (42, NULL, 'Hướng dẫn nhận thanh toán ', '', '', '', '', '', '\r\n<p>Updating...</p>\r\n<script src=\"//cdn.public.flmngr.com/FLMNFLMN/widgets.js\"></script>\r\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2020-10-29', '2024-08-08', NULL, NULL, '');
INSERT INTO `gon_khoe_tarticle` VALUES (46, NULL, 'FLASH SALE Giờ Kim Cương “17H ĐẾN 20H”', '', '', '', '<p style=\"margin:0cm 0cm 10pt\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Th&ecirc;m ngay v&agrave;o giỏ h&agrave;ng của bạn 5 m&oacute;n h&agrave;ng m&agrave; #Apupi chuẩn bị &ldquo;Bật tung Sale&rdquo; </span></span></span></p>\n\n<p style=\"margin:0cm 0cm 10pt\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Chỉ c&ograve;n v&agrave;i giờ nữa Flash Sale diễn ra v&agrave;o &ldquo;17h đến 20h&rdquo; chốt ngay kẻo trễ hẹn</span></span></span></p>\n', '', '<h2 style=\"margin: 0cm 0cm 10pt;\"><span style=\"font-size:22px;\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">FLASH SALE Giờ Kim Cương &ldquo;17H ĐẾN 20H&rdquo;</span></span></span></h2>\n\n<h2 style=\"margin: 0cm 0cm 10pt;\"><img alt=\"FLASH SALE Giờ Kim Cương “17H ĐẾN 20H”\" src=\"/fileman/Uploads/hi/Flash_sale_2.jpg\" /><img alt=\"FLASH SALE Giờ Kim Cương “17H ĐẾN 20H”\" src=\"/fileman/Uploads/hi/Flash_sale_3.jpg\" /></h2>\n\n<p style=\"margin:0cm 0cm 10pt\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Th&ecirc;m ngay v&agrave;o giỏ h&agrave;ng của bạn 5 m&oacute;n h&agrave;ng m&agrave; #Apupi chuẩn bị &ldquo;Bật tung Sale&rdquo; </span></span></span></p>\n\n<p style=\"margin:0cm 0cm 10pt\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Chỉ c&ograve;n v&agrave;i giờ nữa Flash Sale diễn ra v&agrave;o &ldquo;17h đến 20h&rdquo; chốt ngay kẻo trễ hẹn </span></span></span></p>\n\n<p style=\"margin:0cm 0cm 10pt\"><img alt=\"FLASH SALE Giờ Kim Cương “17H ĐẾN 20H”\" src=\"/fileman/Uploads/hi/Flash_sale_4.jpg\" /><img alt=\"FLASH SALE Giờ Kim Cương “17H ĐẾN 20H”\" src=\"/fileman/Uploads/hi/Flash_sale_5.jpg\" /><img alt=\"FLASH SALE Giờ Kim Cương “17H ĐẾN 20H”\" src=\"/fileman/Uploads/hi/Flash_sale_1.jpg\" /></p>\n\n<p style=\"margin:0cm 0cm 10pt\"><strong><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">5 M&oacute;n h&agrave;ng &ldquo;Bật tung Sale&rdquo;</span></span></span></strong></p>\n\n<ul>\n	<li style=\"margin: 0cm 0cm 10pt;\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Kem dưỡng da Glutathione Bright tone up cream #259k chỉ c&ograve;n #203k</span></span></span></li>\n	<li style=\"margin: 0cm 0cm 10pt;\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Tinh chất dưỡng da EPONA #455k chỉ c&ograve;n #375k </span></span></span></li>\n	<li style=\"margin: 0cm 0cm 10pt;\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Kem chống nanwgns SkinAqua #225k chỉ c&ograve;n #165k</span></span></span></li>\n	<li style=\"margin: 0cm 0cm 10pt;\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Sữa rửa mặt PH Sur Medic #209k chỉ c&ograve;n #177k</span></span></span></li>\n	<li style=\"margin: 0cm 0cm 10pt;\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Kem chống nắng Sur Medic #225k chỉ c&ograve;n #185k</span></span></span></li>\n</ul>\n\n<p style=\"margin:0cm 0cm 10pt\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">Fash sale diễn ra từ ng&agrave;y 20/9 đến hết ng&agrave;y 23/9 đ&uacute;ng v&agrave;o 17h đến 20h th&ocirc;i nh&eacute; c&aacute;c t&igrave;nh y&ecirc;u ơi , Phải th&ecirc;m ngay v&agrave;o giỏ h&agrave;ng th&ocirc;i </span></span></span></p>\n\n<p style=\"margin:0cm 0cm 10pt\"><span style=\"font-size:11pt\"><span style=\"line-height:115%\"><span style=\"font-family:Arial,&quot;sans-serif&quot;\">#apupi #flashsale #sale #giare #duongda #chongnang </span></span></span></p>\n', '', '', '1', 0, NULL, NULL, '', 'Thêm ngay vào giỏ hàng của bạn 5 món hàng mà #Apupi chuẩn bị “Bật tung Sale”\n\nChỉ còn vài giờ nữa Flash Sale diễn ra vào “17h đến 20h” chốt ngay kẻo trễ hẹn', 778, 778, '2022-09-20', '2022-09-20', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tarticle` VALUES (47, NULL, 'Quy định đăng bình luận', '', '', '', '<p>Quy định đăng b&igrave;nh luận</p>\n', '', '<p><em>Updating...</em></p>\n', '', '', '1', 0, NULL, NULL, '', '', 1, 1, '2023-03-02', '2023-03-02', NULL, NULL, NULL);

-- ----------------------------
-- Table structure for gon_khoe_tbanner_images
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tbanner_images`;
CREATE TABLE `gon_khoe_tbanner_images`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbanner_images` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `cview` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_loc_banner` int NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tbanner_images
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tbooking
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tbooking`;
CREATE TABLE `gon_khoe_tbooking`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cfullname` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Họ tên khách hàng / bệnh nhân',
  `cphone` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Số điện thoại',
  `cemail` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Email / Năm sinh & Giới tính',
  `cpackage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Mã gói (FAST_TRACK, check, gon3, gon5, gon10, medical, keep)',
  `nheight` int NULL DEFAULT NULL COMMENT 'Chiều cao (cm)',
  `fweight` float(5, 1) NULL DEFAULT NULL COMMENT 'Cân nặng (kg)',
  `fbmi` float(4, 1) NULL DEFAULT NULL COMMENT 'Chỉ số BMI',
  `fbmr` int NULL DEFAULT NULL COMMENT 'Chỉ số BMR (kcal)',
  `ftdee` int NULL DEFAULT NULL COMMENT 'Chỉ số TDEE (kcal)',
  `cgoal` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Mục tiêu giảm kg / can thiệp',
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Ghi chú / Toàn bộ hồ sơ tiền sử bệnh nhân kê khai',
  `nstatus` int NULL DEFAULT 0 COMMENT '0: Mới tiếp nhận, 1: Bác sĩ đã xem, 2: Đã tư vấn, 3: Đã hẹn khám, 4: Hủy',
  `ddate01` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Ngày giờ gửi hồ sơ',
  `cip` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'IP khách hàng / bệnh nhân',
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 2 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tbooking
-- ----------------------------
INSERT INTO `gon_khoe_tbooking` VALUES (1, 'KH 001', '0937111111', NULL, 'gon3', 165, 68.0, 25.0, 1390, 1912, NULL, 'Gói quan tâm: gon3 | Chiều cao: 165cm | Cân nặng: 68kg | BMI: 25.0 | BMR: 1.390 | TDEE: 1.912', 0, '2026-10-20 08:48:12', '::1');

-- ----------------------------
-- Table structure for gon_khoe_tbrand_products
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tbrand_products`;
CREATE TABLE `gon_khoe_tbrand_products`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_material_products` int NULL DEFAULT NULL,
  `nid_cat_products` int NULL DEFAULT NULL,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbrand_products` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` int NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `cbanner` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tbrand_products
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tcat_news
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tcat_news`;
CREATE TABLE `gon_khoe_tcat_news`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_section_news` int NULL DEFAULT NULL,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccat_news` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nspecial` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tcat_news
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tcat_products
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tcat_products`;
CREATE TABLE `gon_khoe_tcat_products`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_material_products` int NULL DEFAULT NULL,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccat_products` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `eng_ccat_products` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` int NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `cproduct_fb` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nspecial` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbanner1` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbanner2` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbanner3` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 2 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tcat_products
-- ----------------------------
INSERT INTO `gon_khoe_tcat_products` VALUES (1, NULL, 'goi-giam-can-cam-ket', 'Gói Giảm Cân Cam Kết Gọn Khoẻ', 'Commitment Weight Loss Packages', 'Gói giảm cân cam kết', NULL, 'Chương trình giảm cân & sức khỏe chuyển hóa chuẩn y khoa', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- ----------------------------
-- Table structure for gon_khoe_tcheck_events
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tcheck_events`;
CREATE TABLE `gon_khoe_tcheck_events`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cintake_id` varchar(64) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Mã phiên hồ sơ hợp nhất (không chứa PII)',
  `cevent_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL COMMENT 'open, start, section_complete, result_viewed, submit_attempt, submit_success, submit_failure',
  `cstep` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Bước hoặc phân đoạn tương ứng',
  `ctriage_color` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Màu phân loại (nếu ở bước kết quả)',
  `cutm_source` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Nguồn traffic / UTM',
  `cmeta_json` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Metadata ẩn danh phục vụ thống kê chuyển đổi',
  `ddate01` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `cip_hash` varchar(64) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Hash ẩn danh IP',
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_intake`(`cintake_id`) USING BTREE,
  INDEX `idx_event`(`cevent_name`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 28 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci COMMENT = 'Nhật ký sự kiện ẩn danh CHECK 5 phút & CHECK Plus' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tcheck_events
-- ----------------------------
INSERT INTO `gon_khoe_tcheck_events` VALUES (1, 'GK-20261102-BRML8161', 'open', 'hero_cta', '', 'direct_website', '{\"ts\":1793590658}', '2026-11-02 10:37:38', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (2, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-1', '', 'direct_website', '{\"ts\":1793590666}', '2026-11-02 10:37:46', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (3, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-2', '', 'direct_website', '{\"ts\":1793590667}', '2026-11-02 10:37:47', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (4, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-3', '', 'direct_website', '{\"ts\":1793590669}', '2026-11-02 10:37:49', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (5, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-4', '', 'direct_website', '{\"ts\":1793590670}', '2026-11-02 10:37:50', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (6, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-5', '', 'direct_website', '{\"ts\":1793590671}', '2026-11-02 10:37:51', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (7, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-6', '', 'direct_website', '{\"ts\":1793590674}', '2026-11-02 10:37:54', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (8, 'GK-20261102-BRML8161', 'result_viewed', '06_result', 'INCOMPLETE', 'direct_website', '{\"ts\":1793590680}', '2026-11-02 10:38:00', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (9, 'GK-20261102-BRML8161', 'start', '01_basic', '', 'direct_website', '{\"ts\":1793590691}', '2026-11-02 10:38:11', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (10, 'GK-20261102-BRML8161', 'submit_success', '06_submit', 'INCOMPLETE', 'direct_website', '{\"record_id\":2,\"ruleset_version\":\"ruleset_v1.0_20261031\"}', '2026-11-02 10:38:20', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (11, 'GK-20261102-BRML8161', 'submit_attempt', '06_submit', 'INCOMPLETE', 'direct_website', '{\"ts\":1793590700}', '2026-11-02 10:38:20', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (12, 'GK-20261102-BRML8161', 'open', 'hero_cta', '', 'direct_website', '{\"ts\":1793591201}', '2026-11-02 10:46:41', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (13, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-3', '', 'direct_website', '{\"ts\":1793591203}', '2026-11-02 10:46:43', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (14, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-4', '', 'direct_website', '{\"ts\":1793591204}', '2026-11-02 10:46:44', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (15, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-5', '', 'direct_website', '{\"ts\":1793591206}', '2026-11-02 10:46:46', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (16, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-6', '', 'direct_website', '{\"ts\":1793591209}', '2026-11-02 10:46:49', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (17, 'GK-20261102-BRML8161', 'open', 'nav_button', '', 'direct_website', '{\"ts\":1793591235}', '2026-11-02 10:47:15', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (18, 'GK-20261102-BRML8161', 'open', 'nav_menu', '', 'direct_website', '{\"ts\":1793593016}', '2026-11-02 11:16:56', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (19, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-2', '', 'direct_website', '{\"ts\":1793593156}', '2026-11-02 11:19:16', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (20, 'GK-20261102-BRML8161', 'start', '01_basic', '', 'direct_website', '{\"ts\":1793593160}', '2026-11-02 11:19:20', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (21, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-4', '', 'direct_website', '{\"ts\":1793593163}', '2026-11-02 11:19:23', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (22, 'GK-20261102-BRML8161', 'section_complete', 'cp-step-5', '', 'direct_website', '{\"ts\":1793593173}', '2026-11-02 11:19:33', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (23, 'GK-20261102-BRML8161', 'result_viewed', '06_result', 'YELLOW', 'direct_website', '{\"ts\":1793593199}', '2026-11-02 11:19:59', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (24, 'GK-20261102-XCOQ6427', 'open', 'nav_button', '', 'direct_website', '{\"ts\":1793595149}', '2026-11-02 11:52:29', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (25, 'GK-20261102-XCOQ6427', 'section_complete', 'cp-step-3', '', 'direct_website', '{\"ts\":1793595153}', '2026-11-02 11:52:33', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (26, 'GK-20261102-XCOQ6427', 'section_complete', 'cp-step-4', '', 'direct_website', '{\"ts\":1793595154}', '2026-11-02 11:52:34', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');
INSERT INTO `gon_khoe_tcheck_events` VALUES (27, 'GK-20261102-5ZDU7188', 'open', 'nav_button', '', 'direct_website', '{\"ts\":1793604102}', '2026-11-02 14:21:42', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3');

-- ----------------------------
-- Table structure for gon_khoe_tcheck_rulesets
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tcheck_rulesets`;
CREATE TABLE `gon_khoe_tcheck_rulesets`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cruleset_version` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cform_version` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT 'check_plus_v1.1',
  `cconsent_version` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT 'consent_v1.0_20261031',
  `ctitle` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cconfig_json` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nis_active` tinyint(1) NULL DEFAULT 1,
  `ddate01` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_ruleset_version`(`cruleset_version`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 2 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of gon_khoe_tcheck_rulesets
-- ----------------------------
INSERT INTO `gon_khoe_tcheck_rulesets` VALUES (1, 'ruleset_v1.0_20261031', 'check_plus_v1.1', 'consent_v1.0_20261031', 'Cấu hình quy tắc phân loại 4 màu & gợi ý gói CHECK Plus v1.0', '{\"ruleset_version\":\"ruleset_v1.0_20261031\",\"form_version\":\"check_plus_v1.1\",\"consent_version\":\"consent_v1.0_20261031\",\"bmi_thresholds\":{\"underweight\":18.5,\"overweight\":23.0,\"obese_1\":25.0,\"obese_2\":30.0},\"waist_thresholds\":{\"female\":80.0,\"male\":90.0},\"packages\":{\"gon-3-5\":{\"code\":\"gon-3-5\",\"title\":\"GỌN 3 / GỌN 5 – chương trình để tìm hiểu\",\"msg\":\"Chương trình có thể phù hợp để tìm hiểu\"},\"gon-10\":{\"code\":\"gon-10\",\"title\":\"GỌN 10 – chương trình để tìm hiểu\",\"msg\":\"Bác sĩ sẽ xác nhận mục tiêu và liệu trình\"},\"remit\":{\"code\":\"remit\",\"title\":\"REMIT – đánh giá chuyển hóa\",\"msg\":\"Cần xét nghiệm và đánh giá chuyên môn\"},\"medical\":{\"code\":\"medical\",\"title\":\"GỌN KHỎE MEDICAL – đánh giá phù hợp\",\"msg\":\"Ưu tiên tư vấn bác sĩ trước khi chọn gói\"},\"keep\":{\"code\":\"keep\",\"title\":\"GỌN KHỎE KEEP – duy trì kết quả\",\"msg\":\"Chương trình duy trì kết quả để tìm hiểu\"}}}', 1, '2026-11-02 10:00:00');

-- ----------------------------
-- Table structure for gon_khoe_tcolor
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tcolor`;
CREATE TABLE `gon_khoe_tcolor`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_product` int NULL DEFAULT NULL,
  `cname` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `fprice` float(12, 0) NULL DEFAULT NULL,
  `fprice_sale` float(12, 0) NULL DEFAULT NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` int NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `ccode_color` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cdescription` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nremain` int NULL DEFAULT NULL,
  `cbarcode` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 3 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tcolor
-- ----------------------------
INSERT INTO `gon_khoe_tcolor` VALUES (1, 3, 'Ban ngày', 220000, 190000, 1, 1, NULL, NULL, NULL, NULL, '', '', 0, '');
INSERT INTO `gon_khoe_tcolor` VALUES (2, 3, 'Ban đêm', 210000, 190000, 1, 2, NULL, NULL, NULL, NULL, '', '', 0, '');

-- ----------------------------
-- Table structure for gon_khoe_tconfig
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tconfig`;
CREATE TABLE `gon_khoe_tconfig`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cname` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cvalue` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` varchar(25) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT NULL,
  `ddate02` datetime NULL DEFAULT NULL,
  `cimage` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nstatus` int NULL DEFAULT 1,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 39 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tconfig
-- ----------------------------
INSERT INTO `gon_khoe_tconfig` VALUES (1, '123', 'email contact page', 'lienhe@gonkhoe.vn', '', 713, 1, '2024-06-24 00:00:00', '2026-10-27 00:00:00', NULL, 1);
INSERT INTO `gon_khoe_tconfig` VALUES (2, 'fds', 'meta keyword global', 'gon khoe, giam can y khoa, qcare, suc khoe chuyen hoa', '', 741, 1, '2010-01-30 00:00:00', '2026-10-27 00:00:00', NULL, 1);
INSERT INTO `gon_khoe_tconfig` VALUES (3, 'gfd', 'title global', 'Gọn Khoẻ by Qcare – Trung tâm Giảm cân & Sức khỏe Chuyển hóa', '', 741, 1, '2010-01-23 00:00:00', '2026-10-27 00:00:00', NULL, 1);
INSERT INTO `gon_khoe_tconfig` VALUES (4, NULL, 'meta description global', 'Gọn Khoẻ by Qcare – Giảm cân & sức khỏe chuyển hóa có nền tảng y khoa. Bác sĩ đánh giá, xây dựng kế hoạch phù hợp và theo dõi cùng bạn. Cam kết hoàn phí theo số kg chưa đạt.', '', 746, 1, '2011-05-18 00:00:00', '2026-10-27 00:00:00', NULL, 1);
INSERT INTO `gon_khoe_tconfig` VALUES (7, NULL, 'Image FB', 'Image FB', '', 1, 1, '2020-11-13 00:00:00', '2026-10-13 00:00:00', 'sha_20261013095035.webp', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (8, NULL, 'Image logo', 'Image logo', '', 1, 1, '2021-07-09 00:00:00', '2026-10-08 00:00:00', 'logo1_20261008103633.png', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (9, NULL, 'Link FB', 'https://www.facebook.com/facebook', '', 1, 748, '2021-08-24 00:00:00', '2024-07-03 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (11, NULL, 'Link GG', '#', '', 1, 1, '2021-08-24 00:00:00', '2024-06-24 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (12, NULL, 'Hotline', '035.353.8887', '', 1, 1, '2021-09-13 00:00:00', '2026-10-27 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (14, NULL, 'Link Shopee', '#', '', 1, 1, '2021-09-14 00:00:00', '2024-06-24 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (15, NULL, 'Link Tiktok', '#', '', 1, 1, '2022-10-27 00:00:00', '2024-06-24 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (16, NULL, 'Link Lazada', '#', '', 1, 1, '2023-04-24 00:00:00', '2024-06-24 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (17, NULL, 'Link chat Zalo', 'https://zalo.me/035.353.8887', '', 1, 1, '2023-04-25 00:00:00', '2026-10-13 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (19, NULL, 'Chat Facebook', '#', '', 1, 1, '2024-06-24 00:00:00', '2024-06-24 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (20, NULL, 'Địa chỉ', 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM', '', 1, 1, '2024-06-27 00:00:00', '2026-10-27 00:00:00', '', 1);
INSERT INTO `gon_khoe_tconfig` VALUES (21, NULL, 'Flash Sale', '07/29/2024 18:00:00', 'mm/dd/yyyy hh:mm:ss', 1, 1, '2024-07-29 00:00:00', '2024-07-29 00:00:00', '', 1);

-- ----------------------------
-- Table structure for gon_khoe_tcookie
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tcookie`;
CREATE TABLE `gon_khoe_tcookie`  (
  `nid` int NOT NULL,
  `cid_session` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_user` int NULL DEFAULT NULL,
  `ckey` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cvalue` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cstatus` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '0'
) ENGINE = MyISAM CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tcookie
-- ----------------------------
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791442803', 1, 'cookie_config_listview_m_orderby_clause', 'nid', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791442803', 1, 'cookie_config_listview_m_orderby_sort', 'asc', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791442803', 1, 'cookie_config_listview_txt_current_page', '1', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_register_listview_m_orderby_clause', 'nid', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_register_listview_m_orderby_sort', 'asc', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_register_listview_txt_current_page', '0', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_news_listview_m_orderby_clause', 'nid', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_news_listview_m_orderby_sort', 'asc', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_news_listview_txt_current_page', '1', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_cat_product_listview_m_orderby_clause', 'ccat_products', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_cat_product_listview_m_orderby_sort', 'asc', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_cat_product_listview_txt_current_page', '1', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_orderby_clause', 'cproducts', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_orderby_sort', 'asc', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_current_page', '1', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_cbof_nid_material_products', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_cbof_nid_cat_products', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_chkf_ctag', '0', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_txtf_ccode', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_txtf_cproducts', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_txtf_ddate01', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_txtf_cindex', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_txtf_nstatus', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_txtf_ncheck', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_m_txtf_nhethang', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_nhome', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_product_listview_cfreeship', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_booking_listview_m_txtf_cfullname', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_booking_listview_m_txtf_cphone', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_booking_listview_m_cbof_cpackage', '', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_booking_listview_m_cbof_nstatus', '-1', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_banner_images_listview_m_orderby_clause', 'nid', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_banner_images_listview_m_orderby_sort', 'asc', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_banner_images_listview_txt_current_page', '0', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_module_listview_m_orderby_clause', 'nid', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_module_listview_m_orderby_sort', 'asc', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_module_listview_txt_current_page', '1', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_employee_listview_m_orderby_clause', 'ccode', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_employee_listview_m_orderby_sort', 'asc', '1');
INSERT INTO `gon_khoe_tcookie` VALUES (0, '2026_10_08_1791448601', 1, 'cookie_employee_listview_m_current_page', '1', '1');

-- ----------------------------
-- Table structure for gon_khoe_tcustomer
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tcustomer`;
CREATE TABLE `gon_khoe_tcustomer`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cname` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccode` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccode_group` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cap_dung_uu_dai` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cemail` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cphone` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cngay_sinh` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cgender` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cwebsite` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cma_so_thue` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `caddress` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nstatus` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '1',
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tcustomer
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tfast_track
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tfast_track`;
CREATE TABLE `gon_khoe_tfast_track`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cintake_id` varchar(64) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Mã định danh hồ sơ hợp nhất CHECK 5 phút -> CHECK Plus',
  `cfullname` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL COMMENT 'Họ và tên bệnh nhân',
  `cphone` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL COMMENT 'Số điện thoại liên hệ',
  `cgender` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Giới tính (Nam, Nữ, Khác)',
  `nbirth_year` int NULL DEFAULT NULL COMMENT 'Năm sinh',
  `nheight` float(5, 1) NULL DEFAULT NULL,
  `fweight` float(5, 1) NULL DEFAULT NULL COMMENT 'Cân nặng (kg)',
  `fbmi` float(4, 1) NULL DEFAULT NULL COMMENT 'Chỉ số BMI định hướng',
  `fwaist` float(5, 1) NULL DEFAULT NULL COMMENT 'Vòng eo (cm)',
  `ctarget_kg` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Mức giảm kg mong muốn',
  `cconditions` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Tiền sử bệnh lý nền đã chọn',
  `cconditions_other` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Bệnh lý nền khác ghi chú thêm',
  `cred_flags` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Dấu hiệu cảnh báo cấp cứu đã chọn',
  `cmedications` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Thuốc hoặc TPCN đang điều trị hàng ngày & liều',
  `callergies` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Tiền sử dị ứng thuốc và thực phẩm & phản ứng',
  `cpast_treatment` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Phương pháp giảm cân đã thử & tác dụng phụ',
  `cfamily_history` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Tiền sử gia đình',
  `clifestyle_json` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Vận động, giấc ngủ, hút thuốc, rượu bia',
  `clab_results` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Kết quả xét nghiệm gần đây',
  `dlab_date` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Ngày xét nghiệm gần nhất',
  `cgoals` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Mục tiêu chăm sóc sức khỏe của bệnh nhân',
  `cobstacle` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Khó khăn lớn nhất khi giảm cân',
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Ghi chú / Thông tin khác muốn báo Bác sĩ',
  `ctriage_color` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Phân loại 4 màu: RED, ORANGE, YELLOW, GREEN, INCOMPLETE',
  `ctriage_reasons` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Lý do phân loại màu',
  `crecommended_pkgs` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Tối đa 2 gói gợi ý để tìm hiểu',
  `cform_version` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT 'check_plus_v1.1' COMMENT 'Phiên bản biểu mẫu',
  `cruleset_version` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT 'ruleset_v1.0_20261031' COMMENT 'Phiên bản bộ quy tắc phân loại',
  `cconsent_version` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT 'consent_v1.0_20261031' COMMENT 'Phiên bản đồng ý xử lý dữ liệu',
  `nconsent` tinyint(1) NULL DEFAULT 1 COMMENT '1: Đã đồng ý xử lý dữ liệu y tế',
  `cpatient_entered_json` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Dữ liệu do bệnh nhân tự khai (patient_entered)',
  `ccalculated_json` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Dữ liệu hệ thống tính (calculated)',
  `cclinician_verified_json` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Dữ liệu bác sĩ xác minh (clinician_verified)',
  `cutm_source` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Nguồn traffic / UTM',
  `crequest_hash` varchar(64) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Hash chống gửi trùng',
  `cdoctor_note` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL COMMENT 'Ghi chú / Đánh giá nội bộ của Bác sĩ',
  `nstatus` int NULL DEFAULT 0 COMMENT '0: Mới tiếp nhận, 1: Đã liên hệ, 2: Bác sĩ khám 1:1, 3: Đã lên phác đồ, 4: Hủy',
  `ddate01` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Ngày giờ gửi hồ sơ',
  `cip` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL COMMENT 'Địa chỉ IP bệnh nhân',
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_phone`(`cphone`) USING BTREE,
  INDEX `idx_status`(`nstatus`) USING BTREE,
  INDEX `idx_date`(`ddate01`) USING BTREE,
  INDEX `idx_intake_id`(`cintake_id`) USING BTREE,
  INDEX `idx_request_hash`(`crequest_hash`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 3 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci COMMENT = 'Hồ sơ GỌN KHỎE CHECK Plus – Sàng lọc & Hồ sơ sức khỏe' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tfast_track
-- ----------------------------
INSERT INTO `gon_khoe_tfast_track` VALUES (1, NULL, 'KH 001', '09378122333', 'Nữ', NULL, NULL, NULL, NULL, NULL, NULL, 'Tăng huyết áp, Hội chứng buồng trứng đa nang (PCOS)', '', NULL, '', '', NULL, NULL, NULL, NULL, NULL, 'Giảm cân cam kết số kg chuẩn (GỌN 3 - 5 - 10)', 'Dễ tái tăng cân sau khi nhịn ăn (Hiệu ứng Yo-yo)', 'test', NULL, NULL, NULL, 'check_plus_v1.1', 'ruleset_v1.0_20261031', 'consent_v1.0_20261031', 1, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-20 08:46:56', '::1');
INSERT INTO `gon_khoe_tfast_track` VALUES (2, 'GK-20261102-BRML8161', 'test', '09378122333', 'Nữ', 1994, 165.0, 68.0, 25.0, NULL, '5', '', '', 'Không có dấu hiệu cảnh báo', '', '', '', '', '{\"activity_level\":\"Ít vận động, ngồi nhiều\",\"sleep_duration\":\"6–8 giờ\\/đêm\",\"smoking\":\"Không\",\"alcohol\":\"Không\"}', '', '', 'Giảm cân / Giảm mỡ', '', '=== HỒ SƠ GỌN KHỎE CHECK PLUS (GK-20261102-BRML8161) ===\n• Phân loại sàng lọc: [INCOMPLETE] CHƯA ĐỦ DỮ LIỆU – Cần bổ sung thông tin\n• Lý do phân loại: Chưa chọn mục Tiền sử bệnh lý nền (Bước 2)\n• Bệnh nhân: test | SĐT: 09378122333 | Giới tính: Nữ | Năm sinh: 1994\n• Thể trạng: Cao 165cm | Nặng 68kg => BMI: 25 | Mục tiêu giảm: 5kg\n• Mục tiêu sức khỏe: Giảm cân / Giảm mỡ\n• Dấu hiệu cảnh báo: Không có dấu hiệu cảnh báo\n• Lối sống: Vận động: Ít vận động, ngồi nhiều | Ngủ: 6–8 giờ/đêm | Hút thuốc: Không | Rượu bia: Không', 'INCOMPLETE', 'Chưa chọn mục Tiền sử bệnh lý nền (Bước 2)', '', 'check_plus_v1.1', 'ruleset_v1.0_20261031', 'consent_v1.0_20261031', 1, '{\"basic\":{\"fullname\":\"test\",\"phone\":\"09378122333\",\"birth_year\":1994,\"gender\":\"Nữ\",\"height_cm\":165,\"weight_kg\":68,\"waist_cm\":\"unanswered\",\"target_kg\":5,\"health_goal\":\"Giảm cân \\/ Giảm mỡ\"},\"medical_history\":{\"selected_codes\":[],\"selected_labels\":\"\",\"other_notes\":\"none\"},\"red_flags\":{\"selected_codes\":[\"none\"],\"selected_labels\":\"Không có dấu hiệu cảnh báo\"},\"medications_allergies\":{\"medications\":\"unanswered\",\"allergies\":\"unanswered\",\"past_treatment\":\"unanswered\",\"family_history\":\"unanswered\"},\"lifestyle_labs\":{\"activity_level\":\"Ít vận động, ngồi nhiều\",\"sleep_duration\":\"6–8 giờ\\/đêm\",\"smoking\":\"Không\",\"alcohol\":\"Không\",\"lab_results\":\"unanswered\",\"lab_date\":\"unanswered\",\"extra_notes\":\"unanswered\"}}', '{\"bmi\":25,\"bmi_category\":\"Thừa cân độ 1 (BMI 25.0 – 29.9)\",\"triage_color\":\"INCOMPLETE\",\"triage_label\":\"CHƯA ĐỦ DỮ LIỆU – Cần bổ sung thông tin\",\"triage_reasons\":[\"Chưa chọn mục Tiền sử bệnh lý nền (Bước 2)\"],\"recommended_packages\":[],\"ruleset_version\":\"ruleset_v1.0_20261031\",\"form_version\":\"check_plus_v1.1\",\"consent_version\":\"consent_v1.0_20261031\",\"calculated_at\":\"2026-11-02T10:38:20+07:00\"}', '{\"verification_status\":\"pending_clinician_review\",\"verified_by\":null,\"verified_at\":null,\"approved_package\":null,\"clinical_notes\":null}', 'direct_website', 'aca8bf240fcc1dd8b7a27105bfc4ec09d7453bac2919fc8799edb46dc0726752', NULL, 0, '2026-11-02 10:38:20', '::1');

-- ----------------------------
-- Table structure for gon_khoe_tfunction
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tfunction`;
CREATE TABLE `gon_khoe_tfunction`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cfunction` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cdel` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tfunction
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tgallery_detail
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tgallery_detail`;
CREATE TABLE `gon_khoe_tgallery_detail`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_product` int NULL DEFAULT NULL,
  `cgallery_detail` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_full` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_thumb` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '1',
  `nindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NULL DEFAULT '1977-01-01 00:00:00',
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tgallery_detail
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tguest_online
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tguest_online`;
CREATE TABLE `gon_khoe_tguest_online`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `csession_id` char(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctime_log` int NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 304572 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = FIXED;

-- ----------------------------
-- Records of gon_khoe_tguest_online
-- ----------------------------
INSERT INTO `gon_khoe_tguest_online` VALUES (304571, 'u0ehf632n33cjjbodlfg0993b5', 1480738928);

-- ----------------------------
-- Table structure for gon_khoe_tlocation_banner
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tlocation_banner`;
CREATE TABLE `gon_khoe_tlocation_banner`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cname` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tlocation_banner
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tmaterial_products
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tmaterial_products`;
CREATE TABLE `gon_khoe_tmaterial_products`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmaterial_products` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `eng_cmaterial_products` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_365` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cicon` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `cnote_365` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `nspecial` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `cproduct_fb` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbanner1` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbanner2` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbanner3` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `clink_banner1` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `clink_banner2` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `clink_banner3` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_group` int NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tmaterial_products
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tmember
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tmember`;
CREATE TABLE `gon_khoe_tmember`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cname` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccode` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cid` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cemail` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cphone` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbirthday` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cgender` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `caddress` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nstatus` int NOT NULL DEFAULT 1,
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `nid_department` int NULL DEFAULT NULL,
  `nid_package` int NULL DEFAULT NULL,
  `cpurchase_date` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cpurchase_time` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cfirst_date_use` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cfirst_time_use` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cend_date_use` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cend_time_use` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctype` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '1',
  `cuserid` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cpassword` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cisadmin` varchar(11) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `cstatus` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '1',
  `cimage` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctime` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctime_search` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cpoint` int NULL DEFAULT 0,
  `cactive` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `cactive_code` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tmember
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tmenu
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tmenu`;
CREATE TABLE `gon_khoe_tmenu`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_parent` int NOT NULL,
  `cmenu` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cicon_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnode` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `csystem` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '1',
  `nid_function` int NULL DEFAULT NULL,
  `cindex` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '999',
  `cbasic` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  `cnote` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cstatus` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  `cdel` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `niduser01` int NOT NULL DEFAULT 1,
  `niduser02` int NOT NULL DEFAULT 1,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tmenu
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tmodule
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tmodule`;
CREATE TABLE `gon_khoe_tmodule`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmodule` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `eng_cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `clink` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 41 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tmodule
-- ----------------------------
INSERT INTO `gon_khoe_tmodule` VALUES (30, 'check_fee', 'Phí khám CHECK bác sĩ (VNĐ)', NULL, NULL, '500000', NULL, 1, '1', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (31, 'stat_clients', 'Thống kê: Khách hàng đồng hành', NULL, NULL, '100%', NULL, 1, '2', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (32, 'stat_success', 'Thống kê: Tỷ lệ đạt mục tiêu (%)', NULL, NULL, '92%', NULL, 1, '3', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (33, 'stat_doctor', 'Thống kê: Tỷ lệ bác sĩ đồng hành', NULL, NULL, '1:1', NULL, 1, '4', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (34, 'doctor_name', 'Bác sĩ phụ trách chuyên môn', NULL, NULL, 'ThS.BS Lê Minh Quang & Đội ngũ Chuyên gia Qcare', NULL, 1, '5', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (35, 'doctor_spec', 'Chuyên khoa bác sĩ', NULL, NULL, 'Chuyên khoa Nội tiết • Tiểu đường • Y học chuyển hóa', NULL, 1, '6', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (36, 'hero_title', 'Tiêu đề chính Hero', NULL, NULL, 'GIẢM CÂN, ĐÂU CẦN PHẢI KHỔ.', NULL, 1, '7', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (37, 'hero_subtitle', 'Phụ đề Hero', NULL, NULL, 'Giảm cân & sức khỏe chuyển hóa', NULL, 1, '8', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (38, 'hero_description', 'Mô tả giới thiệu Hero', NULL, NULL, 'Giảm cân & sức khỏe chuyển hóa — nhanh, thuận tiện, có nền tảng y khoa. Bác sĩ đánh giá, xây dựng kế hoạch phù hợp và theo dõi cùng bạn.', NULL, 1, '9', NULL, NULL, '2026-10-12', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (39, 'brand_full_name', 'Tên đầy đủ thương hiệu', NULL, NULL, 'Gọn Khoẻ by Qcare – Trung tâm Giảm cân & Sức khỏe Chuyển hóa', NULL, 1, '10', NULL, NULL, '2026-10-27', '2026-10-27', NULL);
INSERT INTO `gon_khoe_tmodule` VALUES (40, 'check_plus_ruleset_v1', 'Cấu hình quy tắc phân loại 4 màu & gợi ý gói CHECK Plus v1.0', 'ruleset_v1.0_20261031', NULL, '{\"ruleset_version\":\"ruleset_v1.0_20261031\",\"form_version\":\"check_plus_v1.1\",\"consent_version\":\"consent_v1.0_20261031\",\"bmi_thresholds\":{\"underweight\":18.5,\"overweight\":23.0,\"obese_1\":25.0,\"obese_2\":30.0},\"waist_thresholds\":{\"female\":80,\"male\":90},\"packages\":{\"gon-3-5\":{\"title\":\"GỌN 3 / GỌN 5 – chương trình để tìm hiểu\",\"msg\":\"Chương trình có thể phù hợp để tìm hiểu\"},\"gon-10\":{\"title\":\"GỌN 10 – chương trình để tìm hiểu\",\"msg\":\"Bác sĩ sẽ xác nhận mục tiêu và liệu trình\"},\"remit\":{\"title\":\"REMIT – đánh giá chuyển hóa\",\"msg\":\"Cần xét nghiệm và đánh giá chuyên môn\"},\"medical\":{\"title\":\"GỌN KHỎE MEDICAL – đánh giá phù hợp\",\"msg\":\"Ưu tiên tư vấn bác sĩ trước khi chọn gói\"},\"keep\":{\"title\":\"GỌN KHỎE KEEP – duy trì kết quả\",\"msg\":\"Chương trình duy trì kết quả để tìm hiểu\"}}}', NULL, 1, '11', NULL, NULL, '2026-11-02', '2026-11-02', NULL);

-- ----------------------------
-- Table structure for gon_khoe_tnews
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tnews`;
CREATE TABLE `gon_khoe_tnews`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_section_news` int NULL DEFAULT NULL,
  `nid_cat_news` int NOT NULL,
  `ccode` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctitle` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cview` varchar(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cauthor` varchar(300) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nhit` int NULL DEFAULT NULL,
  `nimg` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `alwcmt` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cshort_content` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `ccontent` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `cimage_height` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_thumb` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_fb` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_iphone` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nactive` int NULL DEFAULT NULL,
  `nstatus` int NULL DEFAULT NULL,
  `chome` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ctime` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `cmphq` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `cmp365` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cdate` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cproduct_str_id` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tnews
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_torder
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_torder`;
CREATE TABLE `gon_khoe_torder`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccode_vtp` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_customer` int NULL DEFAULT NULL,
  `nid_order_status` int NULL DEFAULT NULL,
  `nid_ship_type` int NULL DEFAULT NULL,
  `cfullname` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `caddress` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `caddress_full` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cphone` varchar(15) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cemail` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ddate_delivery` date NULL DEFAULT NULL,
  `cnote` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cadmin_note` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nstatus` int NULL DEFAULT 0,
  `cflash` varchar(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ntotal` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nsale` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cship` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctime` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cgiam_gia` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctime01` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `nid_code_sale` int NULL DEFAULT NULL,
  `ctime_search` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_province` int NULL DEFAULT NULL,
  `nid_district` int NULL DEFAULT NULL,
  `nid_ward` int NULL DEFAULT NULL,
  `cshop` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccode_sale` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_prize` int NULL DEFAULT NULL,
  `cname_prize` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `utm_source` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cip` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nid_member` int NULL DEFAULT NULL,
  `ctype` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `ctime_giao_hang` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmethod` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  `vnp_TmnCode` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_Amount` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_BankCode` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_BankTranNo` varchar(300) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_CardType` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_PayDate` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_OrderInfo` varchar(300) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_TransactionNo` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_ResponseCode` varchar(5) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_TransactionStatus` varchar(5) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_TxnRef` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_SecureHashType` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `vnp_SecureHash` varchar(300) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `csite` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cin_hoa_don` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cvoucher` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `caddress_type` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_torder
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_torder_detail
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_torder_detail`;
CREATE TABLE `gon_khoe_torder_detail`  (
  `nid_product` int NOT NULL AUTO_INCREMENT,
  `nid_order` int NOT NULL,
  `nquantity` int NULL DEFAULT NULL,
  `cprice` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cprice_sale` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cflash_sale` varchar(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niscolor` int NOT NULL DEFAULT 0,
  `cmua_kem` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  PRIMARY KEY (`nid_product`, `nid_order`, `niscolor`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_torder_detail
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_torder_status
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_torder_status`;
CREATE TABLE `gon_khoe_torder_status`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `corder_status` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 7 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_torder_status
-- ----------------------------
INSERT INTO `gon_khoe_torder_status` VALUES (1, '001', 'Mới nhận', 'Mới nhận', 1, '1', 2, NULL, '2010-07-23', NULL);
INSERT INTO `gon_khoe_torder_status` VALUES (2, '002', 'Đang giao hàng', NULL, 1, '2', 2, NULL, '2010-07-23', NULL);
INSERT INTO `gon_khoe_torder_status` VALUES (3, '003', 'Hoàn tất', NULL, 1, '3', 2, NULL, '2010-07-23', NULL);
INSERT INTO `gon_khoe_torder_status` VALUES (4, '004', 'Đã hủy', 'Đã hủy đơn hàng', 1, '4', 2, NULL, '2010-07-23', '0000-00-00');

-- ----------------------------
-- Table structure for gon_khoe_tproduct_images
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tproduct_images`;
CREATE TABLE `gon_khoe_tproduct_images`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_product` int NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cindex` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` varchar(25) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT NULL,
  `ddate02` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `nid`(`nid`, `nid_product`, `cimage`, `ddate01`, `ddate02`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tproduct_images
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tproducts
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tproducts`;
CREATE TABLE `gon_khoe_tproducts`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_material_products` int NULL DEFAULT NULL,
  `nid_cat_products` int NULL DEFAULT NULL,
  `nid_brand_products` int NULL DEFAULT NULL,
  `ctype` int NULL DEFAULT NULL,
  `ccode` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cproducts` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cloai_tin` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nview` int NULL DEFAULT NULL,
  `fprice` float(12, 0) NULL DEFAULT NULL,
  `fprice_sale` float(12, 0) NULL DEFAULT NULL,
  `cdescription` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `fb_cdescription` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cgioi_thieu` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `cdia_diem` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_loai_tin` int NULL DEFAULT NULL,
  `nid_loai_bds` int NULL DEFAULT NULL,
  `nid_province` int NULL DEFAULT 0,
  `nid_district` int NULL DEFAULT 0,
  `nid_huong` int NULL DEFAULT NULL,
  `cdien_tich` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `eng_cdetail` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `cdetail` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cproduct_fb` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_resize` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nspecial_products` int NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `eng_cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `ncheck` int NULL DEFAULT NULL,
  `nhome` int NOT NULL,
  `cindex` varchar(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  `ctime_update` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cphong_an` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `cnha_bep` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `csan_thuong` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `ccho_de_xe` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `cchinh_chu` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `cchieu_ngang` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `cchieu_dai` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cso_lau` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cso_phong_ngu` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cphap_ly` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cduong_truoc_nha` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nspecial` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccode_product` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ckeyword` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nphobien` int NULL DEFAULT 0 COMMENT '1: Gói phổ biến nổi bật, 0: Thường',
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 7 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tproducts
-- ----------------------------
INSERT INTO `gon_khoe_tproducts` VALUES (1, NULL, 1, NULL, NULL, 'check-bac-si', 'Khám CHECK Bác sĩ 1:1', NULL, 'Cửa vào dịch vụ', NULL, 500000, 500000, 'Khấu trừ 100% khi ký gói trong 14 ngày.', NULL, '30-60 phút', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i class=\"fa fa-user-md\" aria-hidden=\"true\"></i> <strong>Khám 1:1:</strong> Bác sĩ chuyên khoa trực tiếp thăm khám</p>\n<p><i class=\"fa fa-calculator\" aria-hidden=\"true\"></i> Đo InBody &amp; tư vấn định lượng dinh dưỡng</p>\n<p><i class=\"fa fa-flask\" aria-hidden=\"true\"></i> Xét nghiệm theo chỉ định chuyên môn</p>\n<p><i class=\"fa fa-credit-card\" aria-hidden=\"true\"></i> Khấu trừ toàn bộ (500.000đ) khi ký gói trong 14 ngày</p>', NULL, NULL, NULL, NULL, 'Khấu trừ 100% vào gói', NULL, 1, NULL, 1, '1', NULL, NULL, NULL, NULL, NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0);
INSERT INTO `gon_khoe_tproducts` VALUES (2, NULL, 1, NULL, NULL, 'gon-3', 'GỌN 3', NULL, 'Lộ trình ngắn', NULL, 12300000, 12300000, 'Quy đổi ~4,10 triệu/kg • Đóng 2 đợt', NULL, '8 tuần', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i aria-hidden=\"true\" class=\"fa fa-bullseye\"></i> <strong>Mục tiêu:</strong> Giảm 3 kg được bác sĩ xác nhận</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-user-md\"></i> <strong>3 buổi bác sĩ</strong> + 3 buổi dinh dưỡng + 3 lần đo</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-check\"></i> <strong>8 lần theo dõi &amp; rà soát nhật ký</strong></p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-syringe\"></i> <i class=\"fa fa-syringe text-amber-600\"></i> <strong>Thuốc (Tùy chọn y khoa):</strong> Tối đa 8 liều tiêm khi BS chỉ định (Không bắt buộc)</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-flask\"></i> Hạn mức xét nghiệm theo chỉ định: 500.000đ</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-file-text\"></i> Báo cáo tiến độ tuần 4 &amp; tuần 8</p>\r\n\r\n<p class=\"highlight\"><i aria-hidden=\"true\" class=\"fa fa-shield\"></i> <strong>Đồng hành thêm tối đa 2 tuần miễn phí nếu chưa đạt</strong></p>\r\n<script data-ts=\"1791860072872\" src=\"https://cdn.n1ed.com/widgets.js?apiKey=FLMNFLMN\"></script>', NULL, NULL, NULL, NULL, 'Cam kết giảm 3kg', NULL, 1, NULL, 1, '2', NULL, 1, NULL, '2026-10-13', NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0);
INSERT INTO `gon_khoe_tproducts` VALUES (3, NULL, 1, NULL, NULL, 'gon-5', 'GỌN 5', NULL, 'Lộ trình chuẩn', NULL, 19500000, 17500000, 'Quy đổi ~3,90 triệu/kg • Đóng 3 đợt linh hoạt', NULL, '12 tuần', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i aria-hidden=\"true\" class=\"fa fa-bullseye\"></i> <strong>Mục tiêu:</strong> Giảm 5 kg được bác sĩ xác nhận</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-user-md\"></i> <strong>4 buổi bác sĩ</strong> + 4 dinh dưỡng + 4 lần đo InBody</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-check\"></i> <strong>12 lần theo dõi &amp; rà soát nhật ký</strong></p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-syringe\"></i> <i class=\"fa fa-syringe text-amber-600\"></i> <strong>Thuốc (Tùy chọn y khoa):</strong> Tối đa 12 liều tiêm khi BS chỉ định (Không bắt buộc)</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-flask\"></i> Hạn mức xét nghiệm chuyển hóa: 1.000.000đ</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-file-text\"></i> Báo cáo đánh giá tuần 4, 8 &amp; 12</p>\r\n\r\n<p class=\"highlight\"><i aria-hidden=\"true\" class=\"fa fa-shield\"></i> <strong>Đồng hành thêm tối đa 4 tuần miễn phí nếu chưa đạt</strong></p>\r\n<script data-ts=\"1791860083498\" src=\"https://cdn.n1ed.com/widgets.js?apiKey=FLMNFLMN\"></script>', NULL, NULL, NULL, NULL, 'Gói phổ biến nhất', NULL, 1, NULL, 1, '3', NULL, 1, NULL, '2026-10-13', NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1);
INSERT INTO `gon_khoe_tproducts` VALUES (4, NULL, 1, NULL, NULL, 'gon-10', 'GỌN 10', NULL, 'Lộ trình chuyên sâu', NULL, 34900000, 34900000, 'Quy đổi ~3,49 triệu/kg • Đóng 3 đợt (~11,63 triệu / đợt)', NULL, '24 tuần', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i aria-hidden=\"true\" class=\"fa fa-bullseye\"></i> <strong>Mục tiêu:</strong> Giảm 10 kg được bác sĩ xác nhận</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-user-md\"></i> <strong>7 buổi bác sĩ</strong> + 7 dinh dưỡng + 7 lần đo</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-check\"></i> <strong>24 lần theo dõi &amp; rà soát nhật ký</strong></p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-syringe\"></i> <i class=\"fa fa-syringe text-amber-600\"></i> <strong>Thuốc (Tùy chọn y khoa):</strong> Tối đa 24 liều tiêm khi BS chỉ định (Không bắt buộc)</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-flask\"></i> Hạn mức xét nghiệm chuyển hóa: 1.500.000đ</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-file-text\"></i> Báo cáo mỗi 4 tuần; Đánh giá lại tuần 12</p>\r\n\r\n<p class=\"highlight\"><i aria-hidden=\"true\" class=\"fa fa-shield\"></i> <strong>Đồng hành thêm tối đa 6 tuần miễn phí nếu chưa đạt</strong></p>\r\n<script data-ts=\"1793170411062\" src=\"https://cdn.n1ed.com/widgets.js?apiKey=FLMNFLMN\"></script>', NULL, NULL, NULL, NULL, 'Lộ trình chuyên sâu', NULL, 1, NULL, 1, '4', NULL, 1, NULL, '2026-10-28', NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0);
INSERT INTO `gon_khoe_tproducts` VALUES (5, NULL, 1, NULL, NULL, 'medical', 'MEDICAL', NULL, 'Lộ trình riêng', NULL, 18900000, 18900000, 'Dành cho người có bệnh lý nền phức tạp (tiểu đường, tim mạch, kháng insulin...). Phác đồ y khoa 1:1 theo đánh giá chuyên môn.', NULL, '12 tuần', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i class=\"fa fa-user-md\" aria-hidden=\"true\"></i> <strong>Phác đồ 1:1:</strong> Được thiết kế riêng theo hồ sơ bệnh lý nền</p>\n<p><i class=\"fa fa-heartbeat\" aria-hidden=\"true\"></i> <strong>Đa chuyên khoa:</strong> Bác sĩ nội tiết, tim mạch, dinh dưỡng</p>\n<p class=\"highlight\"><i class=\"fa fa-shield\" aria-hidden=\"true\"></i> <strong>Kiểm soát an toàn y khoa:</strong> Không ép cân cấp tốc, tập trung ổn định chỉ số sinh hóa</p>', NULL, NULL, NULL, NULL, 'Phí tham khảo: 18.900.000 đ', NULL, 1, NULL, 0, '5', NULL, NULL, NULL, NULL, NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0);
INSERT INTO `gon_khoe_tproducts` VALUES (6, NULL, 1, NULL, NULL, 'keep', 'GỌN KHOẺ KEEP – Giữ kết quả giảm cân & sức khỏe chuyển hóa', NULL, 'Duy trì vóc dáng', NULL, 2970000, 2970000, 'Theo dõi cân nặng, vòng eo, thói quen và đánh giá lại khi cần sau khi hoàn thành gói kg. Không bắt buộc mua kèm hoặc trừ tự động.', NULL, '3 tháng/quý', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i class=\"fa fa-refresh\" aria-hidden=\"true\"></i> <strong>Duy trì bền vững:</strong> Giữ vững cân nặng mục tiêu sau khi hoàn thành gói kg</p>\n<p><i class=\"fa fa-cutlery\" aria-hidden=\"true\"></i> <strong>Tư vấn dinh dưỡng định kỳ:</strong> Cập nhật thực đơn phù hợp lối sống dài hạn</p>\n<p class=\"highlight\"><i class=\"fa fa-calendar-check\" aria-hidden=\"true\"></i> <strong>Đo InBody kiểm tra mỗi tháng:</strong> Phát hiện sớm dao động cân nặng để điều chỉnh kịp thời</p>', NULL, NULL, NULL, NULL, 'Cơ bản: 2.970.000 đ/quý • Plus: 4.470.000 đ/quý', NULL, 1, NULL, 0, '6', NULL, NULL, NULL, NULL, NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0);

-- ----------------------------
-- Table structure for gon_khoe_tregister
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tregister`;
CREATE TABLE `gon_khoe_tregister`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cname` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cemail` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctime` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nstatus` int NOT NULL DEFAULT 1,
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ctime01` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '1977-01-01 00:00:00',
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tregister
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tsection_news
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tsection_news`;
CREATE TABLE `gon_khoe_tsection_news`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `csection_news` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cicon` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tsection_news
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tsession
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tsession`;
CREATE TABLE `gon_khoe_tsession`  (
  `cid_session` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nid_user` int NULL DEFAULT 0,
  `dsession_date` datetime NULL DEFAULT '0000-00-00 00:00:00',
  `cstatus` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  PRIMARY KEY (`cid_session`) USING BTREE
) ENGINE = MyISAM CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tsession
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tsetting
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tsetting`;
CREATE TABLE `gon_khoe_tsetting`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cname` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmeta_key_global` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctitle_global` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmeta_desc_global` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cemail` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cphone` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `caddress` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `caddress_full` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_fb` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_logo` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmau_nen` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmau_menu` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `chien_thi_gia` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `curl` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cstatus` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ccompany` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmau_top` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmau_text_menu` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage_favicon` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_user` int NULL DEFAULT NULL,
  `cbank` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cstk` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmst` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `shopid` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctoken` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `nid_province` int NULL DEFAULT NULL,
  `nid_district` int NULL DEFAULT NULL,
  `nid_ward` int NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 12 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tsetting
-- ----------------------------
INSERT INTO `gon_khoe_tsetting` VALUES (1, '', '', '', '', 'example@gmail.com', '(123) 456-7890', '343/6 Hà Huy Giáp', NULL, '', 'sv3_20231115113838.jpg', '', '', '', '', '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'CÔNG TY TNHH MTV THƯƠNG MẠI VÀ ĐẦU TƯ gon_khoe', '', '', '', 1, 'Vietcombank', '0441003790415', '1111111111', NULL, 'eyJhbGciOiJFUzI1NiJ9.eyJzdWIiOiIwOTM3ODE2ODYyIiwiVXNlcklkIjoxMjEzODYwOSwiRnJvbVNvdXJjZSI6NSwiVG9rZW4iOiJKSFRCQ0VMUUdJWjVGSEMiLCJleHAiOjE3MjA4NjQwNjAsIlBhcnRuZXIiOjEyMTM4NjA5fQ.CwizHmkZmAoMcqWHJBBzMn7wgskeZNW-pmfsU_YFrqEBGRVEBlccdOV99QiVkIBci1H34EHJ166kHPMjAMgfzA', 2, 40, 741);
INSERT INTO `gon_khoe_tsetting` VALUES (2, '', '', '', '', NULL, '0938615437', '343/6 Hà Huy Giáp, Thạnh Lộc, Quận 12, HCM', NULL, '', 'logo_20240124024024.png', '', '', '', '', '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'An Mỹ Computer', '', '', '', 748, 'Vietcombank', '0181003423405', '0000000', '4924627', 'd4717513-d13c-11ee-8586-12380ed2f541', NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (3, '', '', '', '', NULL, '1234567899', 'Địa chỉ', NULL, NULL, 'logo_20230713105738.png', '', '', '', '', '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'Công Ty', '', '', NULL, 755, 'VietinBank', '113366668888', '1111111111', '', NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (4, '', '', '', '', NULL, '111.111.1111', '754 Song hành 22 Thị trấn Hóc Môn', NULL, NULL, 'D2FC26DD-46B1-4517-BDA2-0B6412F1A068_20230710091906.png', '', '', '', '', '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'Chuyện Cái Hẻm', '', '', NULL, 762, 'VietinBank', '11111111111', '1111111111', NULL, NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (5, NULL, NULL, NULL, NULL, NULL, '', 'Địa chỉ', NULL, NULL, NULL, '#784532', '#524039', NULL, NULL, '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'Công Ty', NULL, NULL, NULL, 763, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (6, NULL, NULL, NULL, NULL, 'tuan250@gmail.com', NULL, NULL, NULL, NULL, NULL, '#784532', '#524039', NULL, NULL, '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'admin test', NULL, NULL, NULL, 767, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (7, NULL, NULL, NULL, NULL, 'tuan250990@gmail.com', NULL, NULL, NULL, NULL, NULL, '#784532', '#524039', NULL, NULL, '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'ABC', NULL, NULL, NULL, 762, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (8, NULL, NULL, NULL, NULL, 'loantks@gmail.com', NULL, NULL, NULL, NULL, NULL, '#784532', '#524039', NULL, NULL, '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'bachhoa365', NULL, NULL, NULL, 763, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (9, '', '', '', '', 'info@qcare.com.vn', '0353538887', '41 nguyễn duy hiệu , Phường Thảo Điền, TP Thủ Đức,HCM', NULL, NULL, '250_20231207094705.jpg', '', '', NULL, '', '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'QCARE HEALTH', '', '', NULL, 764, 'BIDV', '8880178759', '0317022884', NULL, NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (10, NULL, NULL, NULL, NULL, 'ngocphatpte@gmail.com', NULL, NULL, NULL, NULL, NULL, '#784532', '#524039', NULL, NULL, '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'Công Ty TNHH TM DV NGỌC PHÁT', NULL, NULL, NULL, 765, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tsetting` VALUES (11, NULL, NULL, NULL, NULL, 'thesun1412@gmail.com', NULL, NULL, NULL, NULL, NULL, '#784532', '#524039', NULL, NULL, '1', '1977-01-01 00:00:00', '1977-01-01 00:00:00', 'noithatbepmd', NULL, NULL, NULL, 766, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- ----------------------------
-- Table structure for gon_khoe_tsponline
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tsponline`;
CREATE TABLE `gon_khoe_tsponline`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cname` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ccontact_nick` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cnote` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT NULL,
  `ddate02` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 29 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tsponline
-- ----------------------------
INSERT INTO `gon_khoe_tsponline` VALUES (27, '1', 'Phòng thiết kế', 'nv_gon_khoe_1', 1, 'Nhân viên hỗ trợ 1', 748, NULL, '2013-08-28 00:00:00', NULL);
INSERT INTO `gon_khoe_tsponline` VALUES (28, '2', 'Phòng tư vấn KH', 'nv_gon_khoe_2', 1, 'Nhân viên hỗ trợ 2', 748, NULL, '2013-08-28 00:00:00', NULL);

-- ----------------------------
-- Table structure for gon_khoe_tstatus
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tstatus`;
CREATE TABLE `gon_khoe_tstatus`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `vni` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `eng` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cgroup` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cdel` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 8 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tstatus
-- ----------------------------
INSERT INTO `gon_khoe_tstatus` VALUES (1, 'Đang dùng', 'Is use', '1', NULL, '0');
INSERT INTO `gon_khoe_tstatus` VALUES (2, 'Không dùng', 'Not use', '1', NULL, '0');
INSERT INTO `gon_khoe_tstatus` VALUES (3, 'Đang thực hiện', 'Processing', '2', NULL, '0');
INSERT INTO `gon_khoe_tstatus` VALUES (4, 'Hết hạn', 'End time', '2', NULL, '0');
INSERT INTO `gon_khoe_tstatus` VALUES (5, 'Hoàn thành', 'Finished', '2', NULL, '0');
INSERT INTO `gon_khoe_tstatus` VALUES (6, 'Mở', 'Unlocked', '3', NULL, '0');
INSERT INTO `gon_khoe_tstatus` VALUES (7, 'Khóa', 'Locked', '3', NULL, '0');

-- ----------------------------
-- Table structure for gon_khoe_ttopmenu
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_ttopmenu`;
CREATE TABLE `gon_khoe_ttopmenu`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ctopmenu` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `clink` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ctag` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cimage` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nstatus` int NULL DEFAULT NULL,
  `cindex` char(4) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `ddate01` date NULL DEFAULT NULL,
  `ddate02` date NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 48 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_ttopmenu
-- ----------------------------
INSERT INTO `gon_khoe_ttopmenu` VALUES (39, 'Giới thiệu', '#gioi-thieu', 'gioi-thieu', '', '', 1, '1', 1, 1, '2026-10-27', '2026-10-27');
INSERT INTO `gon_khoe_ttopmenu` VALUES (40, 'Chương trình', '#chuong-trinh', 'chuong-trinh', '', '', 1, '2', 1, 1, '2026-10-27', '2026-10-27');
INSERT INTO `gon_khoe_ttopmenu` VALUES (41, 'Metabolic Market', '#market', 'metabolic-market', '', '', 1, '3', 1, 1, '2026-10-27', '2026-10-27');
INSERT INTO `gon_khoe_ttopmenu` VALUES (42, 'Hợp tác & Nhượng quyền', '#hop-tac', 'hop-tac-nhuong-quyen', '', '', 1, '4', 1, 1, '2026-10-27', '2026-10-27');
INSERT INTO `gon_khoe_ttopmenu` VALUES (43, 'Kiến thức', '#kien-thuc', 'kien-thuc', '', '', 1, '5', 1, 1, '2026-10-27', '2026-10-27');
INSERT INTO `gon_khoe_ttopmenu` VALUES (44, 'CHECK Plus – Sàng lọc & Hồ sơ sức khỏe', '#check-plus', 'check-plus', '', 'Một điểm truy cập duy nhất hợp nhất sàng lọc & hồ sơ sức khỏe', 1, '6', 1, 1, '2026-11-02', '2026-11-02');

-- ----------------------------
-- Table structure for gon_khoe_tuser
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tuser`;
CREATE TABLE `gon_khoe_tuser`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cuserid` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cpassword` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cemail` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `chandphone` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cfirstname` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cmiddlename` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `clastname` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cisadmin` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `nid_language` int NULL DEFAULT NULL,
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `cstatus` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '1',
  `cdel` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `ddate01` datetime NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NULL DEFAULT '1977-01-01 00:00:00',
  `niduser01` int NULL DEFAULT NULL,
  `niduser02` int NULL DEFAULT NULL,
  `cphone` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cbirthday` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cgender` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cinfo` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `ctype` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cngan_hang` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cso_tai_khoan` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cchi_nhanh` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cavatar` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `clevel` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '1',
  `csum` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0',
  `ctime` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 788 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tuser
-- ----------------------------
INSERT INTO `gon_khoe_tuser` VALUES (1, 'aspoon', 'aspoon', '858fc9840b60a5eaea85b7e1c9a4b77c', 'info@gmail.com', NULL, 'Quản Trị', NULL, 'Hệ Thống', '3', 1, 'khong huy duoc', '1', '0', '1977-01-01 00:00:00', '2009-12-07 00:00:00', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `gon_khoe_tuser` VALUES (748, '', 'admin', '858fc9840b60a5eaea85b7e1c9a4b77c', 'info@gmail.com', NULL, 'Quản Trị', '_', 'Viên', '3', NULL, 'admin12#$', '1', '0', '2013-08-03 00:00:00', '2024-08-22 00:00:00', 746, 748, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- ----------------------------
-- Table structure for gon_khoe_tuser_function
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tuser_function`;
CREATE TABLE `gon_khoe_tuser_function`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_function` int NULL DEFAULT NULL,
  `nid_user` int NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = FIXED;

-- ----------------------------
-- Records of gon_khoe_tuser_function
-- ----------------------------

-- ----------------------------
-- Table structure for gon_khoe_tuser_menu
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tuser_menu`;
CREATE TABLE `gon_khoe_tuser_menu`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `nid_menu` int NULL DEFAULT NULL,
  `nid_user` int NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1633 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = FIXED;

-- ----------------------------
-- Records of gon_khoe_tuser_menu
-- ----------------------------
INSERT INTO `gon_khoe_tuser_menu` VALUES (1631, 12, 747);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1630, 27, 747);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1629, 11, 747);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1616, 15, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1615, 14, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1614, 13, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1613, 12, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1612, 11, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1611, 10, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1610, 8, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1617, 16, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1618, 17, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1619, 18, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1620, 19, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1621, 20, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1622, 21, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1623, 22, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1624, 23, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1625, 24, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1626, 25, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1627, 26, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1628, 27, 746);
INSERT INTO `gon_khoe_tuser_menu` VALUES (1632, 13, 747);

-- ----------------------------
-- Table structure for gon_khoe_tuser_type
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tuser_type`;
CREATE TABLE `gon_khoe_tuser_type`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cuser_type` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cdel` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cfull` char(1) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `cnote` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT NULL,
  `ddate02` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 10 CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of gon_khoe_tuser_type
-- ----------------------------
INSERT INTO `gon_khoe_tuser_type` VALUES (3, '1', 'Administrator', '0', '1', '', '2024-06-24 00:00:00', '2024-06-24 00:00:00');
INSERT INTO `gon_khoe_tuser_type` VALUES (1, '2', 'Editor', '0', NULL, '', '2024-06-24 00:00:00', '2024-06-24 00:00:00');
INSERT INTO `gon_khoe_tuser_type` VALUES (2, '3', 'Manager', '0', NULL, NULL, '2024-06-24 00:00:00', '2024-06-24 00:00:00');

-- ----------------------------
-- Table structure for gon_khoe_tvisitor_counter
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tvisitor_counter`;
CREATE TABLE `gon_khoe_tvisitor_counter`  (
  `nid` int NOT NULL,
  `visitor` int NULL DEFAULT NULL,
  `all_visitor` int NOT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE = MyISAM CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = FIXED;

-- ----------------------------
-- Records of gon_khoe_tvisitor_counter
-- ----------------------------
INSERT INTO `gon_khoe_tvisitor_counter` VALUES (1, 1, 2077);

SET FOREIGN_KEY_CHECKS = 1;
