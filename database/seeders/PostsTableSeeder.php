<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::create([
            'user_id' => 3,
            'category_id' => 1,
            'title' => '43 khối diễu binh, khí tài tiến về Ba Đình sơ duyệt',
            'slug' => 'thoi-su-43-khoi-dieu-binh-khi-tai-tien-ve-ba-dinh-so-duyet',
            'excerpt' => 'Ba tiếng trước giờ sơ duyệt diễu binh, các lực lượng quân đội, công an tiến về quảng trường Ba Đình luyện tập, trong tiếng reo hò của hàng nghìn người, chiều 27/8.',
            'content' => 'Ba tiếng trước giờ sơ duyệt diễu binh, các lực lượng quân đội, công an tiến về quảng trường Ba Đình luyện tập, trong tiếng reo hò của hàng nghìn người, 
        chiều 27/8.<br><br>Khối cờ Đảng, cờ Tổ quốc tập luyện trên Quảng trường Ba Đình. Theo kế hoạch, buổi sơ duyệt diễu binh, diễu hành cấp Nhà nước diễn ra lúc 20h hôm nay, 
        với hơn 16.300 quân nhân thuộc 43 khối đi, 18 khối đứng; 6 khối xe pháo quân sự của Quân đội, 8 khối xe đặc chủng Công an, cùng lực lượng quân đội Nga, Lào, Campuchia.<br><br>
        Đoàn quân đội Hoàng gia Campuchia và quân đội Lào diễu hành trên quảng trường Ba Đình. Hai lực lượng có mặt tại Hà Nội hơn 10 ngày trước theo lời mời của Bộ Quốc phòng để chuẩn bị cho lễ diễu binh,
         diễu hành A80',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 3,
            'category_id' => 2,
            'title' => 'Cả nước hoàn thành xóa 334.200 căn nhà tạm, dột nát',
            'slug' => 'thoi-su-chinh-tri-ca-nuoc-hoan-thanh-xoa-334200-can-nha-tam-dot-nat',
            'excerpt' => 'Gần 50.000 tỷ đồng đã được sử dụng để xóa hơn 334.000 căn nhà tạm, dột nát; trong đó người dân, doanh nghiệp và tổ chức xã hội đóng góp khoảng 24.700 tỷ đồng.',
            'content' => 'Gần 50.000 tỷ đồng đã được sử dụng để xóa hơn 334.000 căn nhà tạm, dột nát; trong đó người dân, doanh nghiệp và tổ chức xã hội đóng góp khoảng 24.700 tỷ đồng.<br><br>
        Tại hội nghị tổng kết chương trình và phong trào thi đua Cả nước chung tay xóa nhà tạm, nhà dột nát sáng 26/8, Bộ trưởng Dân tộc và Tôn giáo Đào Ngọc Dung cho biết Việt Nam đã cơ bản hoàn thành mục tiêu xóa nhà tạm, 
        nhà dột nát trên cả nước. Chương trình kết thúc sau một năm 4 tháng triển khai, về đích sớm hơn 5 năm 4 tháng so với Nghị quyết 42 (đặt mục tiêu đến năm 2030).<br>Nhiều địa phương như Tuyên Quang, Thanh Hóa, Ninh Bình 
        đã huy động nguồn lực cao hơn mức Trung ương quy định; khoảng 60% hộ gia đình tự góp thêm kinh phí để xây dựng khang trang hơn. Cả nước ghi nhận 2,7 triệu ngày công và hơn 454.000 lượt người tham gia hỗ trợ hộ nghèo.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 3,
            'category_id' => 3,
            'title' => 'Có tình trạng cán bộ lợi dụng chính sách nghỉ hưu trước tuổi',
            'slug' => 'thoi-su-ky-nguyen-moi-co-tinh-trang-can-bo-loi-dung-chinh-sach-nghi-huu-truoc-tuoi',
            'excerpt' => 'Ban Chỉ đạo của Chính phủ cho biết có tình trạng một số cán bộ, công chức, viên chức né tránh công việc, lợi dụng chính sách để xin nghỉ hưu trước tuổi.',
            'content' => 'Ban Chỉ đạo của Chính phủ cho biết có tình trạng một số cán bộ, công chức, viên chức né tránh công việc, lợi dụng chính sách để xin nghỉ hưu trước tuổi.<br><br>Trong công văn ngày 24/8, của Chính phủ về sắp xếp đơn vị 
        hành chính các cấp và xây dựng mô hình chính quyền địa phương hai cấp cho biết việc lợi dụng chính sách theo Nghị định 178 và 67 được phát hiện qua phản ánh từ các bộ ngành, địa phương trong quá trình giải quyết chế độ cho cán bộ, 
        công chức, viên chức. Hiện tượng này làm giảm hiệu quả, tính nhân văn của chính sách tinh giản biên chế.<br><br>Ban Chỉ đạo yêu cầu các cơ quan quán triệt, thực hiện chặt chẽ chính sách, xác định đúng diện nghỉ hưu trước tuổi gắn với 
        tinh gọn bộ máy. Người đứng đầu đơn vị phải chịu trách nhiệm nếu để xảy ra tình trạng né tránh, đùn đẩy công việc, lợi dụng chính sách; các trường hợp vi phạm sẽ bị xử lý nghiêm.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 3,
            'category_id' => 4,
            'title' => 'Gia Lai tổ chức hội thảo khoa học về bảo tồn di tích Trường Lũy',
            'slug' => 'thoi-su-dan-sinh-gia-lai-to-chuc-hoi-thao-khoa-hoc-ve-bao-ton-di-tich-truong-luy',
            'excerpt' => 'Hội thảo mở ra bước đầu trong việc lập hồ sơ xếp hạng Trường Lũy Gia Lai là di tích quốc gia, gắn bảo tồn di sản với phát triển kinh tế, văn hóa, du lịch địa phương.',
            'content' => 'Hội thảo mở ra bước đầu trong việc lập hồ sơ xếp hạng Trường Lũy Gia Lai là di tích quốc gia, gắn bảo tồn di sản với phát triển kinh tế, văn hóa, du lịch địa phương.<br><br>Sáng 25/8 tại thành phố Pleiku, 
        Sở Văn hóa, Thể thao và Du lịch tỉnh Gia Lai phối hợp Viện Khoa học xã hội vùng Nam Bộ tổ chức hội thảo khoa học chủ đề "Nghiên cứu giá trị và định hướng bảo tồn, phát huy di tích Trường Lũy", đồng thời công bố sơ bộ kết quả khai 
        quật khảo cổ tại khu vực này.<br><br>Tháng 6, Sở Văn hóa Thông tin Du lịch Gia Lai phối hợp với Viện Khoa học Xã hội vùng Nam Bộ triển khai đợt khai quật khảo cổ tại xã An Lão. Kết quả từ các điểm khai quật như Đồn H4, Đồn Dông Hầm, 
        Đồn An Quang cho thấy kỹ thuật xây dựng linh hoạt, kết hợp vật liệu bản địa và thiết kế quân sự truyền thống.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 3,
            'category_id' => 5,
            'title' => '3.000 cơ hội việc làm tại sân bay Long Thành',
            'slug' => 'thoi-su-viec-lam-3000-co-hoi-viec-lam-tai-san-bay-long-thanh',
            'excerpt' => 'Hơn 3.000 vị trí làm việc tại sân bay Long Thành sẽ được giới thiệu trong ngày hội tuyển dụng 23/8, mở ra cơ hội cho lao động địa phương và sinh viên mới tốt nghiệp.',
            'content' => 'Hơn 3.000 vị trí làm việc tại sân bay Long Thành sẽ được giới thiệu trong ngày hội tuyển dụng 23/8, mở ra cơ hội cho lao động địa phương và sinh viên mới tốt nghiệp.<br><br>Ngày hội việc làm do UBND tỉnh 
        Đồng Nai phối hợp Tổng công ty Cảng hàng không Việt Nam (ACV) tổ chức tại Công viên 3A, xã An Phước, nhằm chuẩn bị nguồn nhân lực cho sân bay Long Thành giai đoạn vận hành.<br>Sự kiện có 8 gian hàng tư vấn, dự kiến 
        thu hút khoảng 2.000 người, phần lớn là học sinh, sinh viên tại Đồng Nai và TP HCM.<br><br>Các vị trí việc làm được giới thiệu tại ngày hội gồm: kỹ sư vận hành, bảo trì thiết bị điện, điện tử - viễn thông, cơ khí - tự động hóa, 
        hóa nghiệm... Giai đoạn đầu, sân bay dự kiến tạo khoảng 3.000 việc làm, riêng ACV có nhu cầu tuyển 1.400 vị trí. Ngoài ra, các hãng hàng không và doanh nghiệp dịch vụ mặt đất sẽ tuyển gần 1.500 lao động để phục vụ hoạt động khai thác.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //-----------------------

        Post::create([
            'user_id' => 3,
            'category_id' => 6,
            'title' => 'Tham vấn kỹ sư suốt 50 phút, phi công không cứu được F-35',
            'slug' => 'the-gioi-tham-van-ky-su-suot-50-phut-phi-cong-khong-cuu-duoc-f-35',
            'excerpt' => 'Phi công F-35 đã trao đổi suốt 50 phút với các kỹ sư Lockheed Martin để giải quyết sự cố càng đáp nhưng bất thành, khiến tiêm kích rơi ở Alaska hồi tháng 1.',
            'content' => 'Phi công F-35 đã trao đổi suốt 50 phút với các kỹ sư Lockheed Martin để giải quyết sự cố càng đáp nhưng bất thành, khiến tiêm kích rơi ở Alaska hồi tháng 1.<br><br>Không quân Mỹ đầu tuần này công bố báo cáo điều tra 
        vụ tai nạn với tiêm kích tàng hình F-35 ngày 28/1 tại Căn cứ Không quân Eielson ở Fairbanks, bang Alaska, Mỹ, cho thấy máy bay gặp nạn do băng bám trên đường ống thủy lực ở mũi và càng đáp, khiến chúng gặp trục trặc.<br><br>Các điều tra 
        viên cho biết sau khi cất cánh, phi công đã cố gắng thu càng đáp máy bay, nhưng hệ thống này không thể thu vào hoàn toàn trong khoang. Phi công cố gắng thao tác lại, hạ càng đáp xuống, nhưng nó bị kẹt ở một góc lệch sang trái.<br><br>Nỗ 
        lực khắc phục sự cố bất thành, phi công đã kết nối cuộc gọi với các kỹ sư của nhà sản xuất máy bay Lockheed Martin, trong khi tiêm kích bay vòng gần căn cứ không quân. Báo cáo cho biết có năm kỹ sư Lockheed Martin tham gia cuộc gọi, 
        gồm một kỹ sư phần mềm cao cấp, một kỹ sư an toàn bay và ba chuyên gia về hệ thống càng đáp.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 3,
            'category_id' => 6,
            'title' => 'Trung Quốc từ chối tham gia đàm phán hạt nhân với Mỹ, Nga',
            'slug' => 'the-gioi-trung-quoc-tu-choi-tham-gia-dam-phan-hat-nhan-voi-my-nga',
            'excerpt' => 'Trung Quốc tuyên bố không tham gia các cuộc đàm phán với Mỹ và Nga, sau khi ông Trump bày tỏ mong muốn Bắc Kinh góp mặt vào nỗ lực phi hạt nhân hóa.',
            'content' => 'Trung Quốc tuyên bố không tham gia các cuộc đàm phán với Mỹ và Nga, sau khi ông Trump bày tỏ mong muốn Bắc Kinh góp mặt vào nỗ lực phi hạt nhân hóa.<br><br>Phát ngôn viên Bộ Ngoại giao Trung Quốc Quách Gia Côn hôm 
        nay nói rằng kỳ vọng Bắc Kinh tham gia các cuộc đàm phán giải trừ vũ khí hạt nhân cùng Mỹ và Nga là "vô lý và phi thực tế".<br><br>"Trung Quốc và Mỹ hoàn toàn không cùng đẳng cấp về năng lực hạt nhân. Môi trường an ninh chiến 
        lược cũng như chính sách hạt nhân của hai nước hoàn toàn khác nhau. Các quốc gia sở hữu kho vũ khí hạt nhân lớn nhất nên nghiêm túc thực hiện trách nhiệm đặc biệt và chính yếu của mình đối với việc giải trừ hạt nhân", ông Quách 
        nói trong cuộc họp báo ở Bắc Kinh.<br><br>Theo ông, Trung Quốc duy trì lực lượng hạt nhân "ở mức tối thiểu cần thiết cho an ninh quốc gia, không theo đuổi chính sách sử dụng vũ khí hạt nhân trước và cũng không tham gia chạy đua vũ trang với bất kỳ quốc gia nào".',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 3,
            'category_id' => 6,
            'title' => 'Cách Tổng thống Hàn Quốc dập lửa căng thẳng trong lần đầu gặp ông Trump',
            'slug' => 'the-gioi-cach-tong-thong-han-quoc-dap-lua-cang-thang-trong-lan-dau-gap-ong-trump',
            'excerpt' => 'Ông Lee Jae-myung liên tục tán dương ông Trump, tạo bầu không khí thân thiện, giúp cuộc gặp với Tổng thống Mỹ diễn ra suôn sẻ, bất chấp những căng thẳng ban đầu.',
            'content' => 'Ông Lee Jae-myung liên tục tán dương ông Trump, tạo bầu không khí thân thiện, giúp cuộc gặp với Tổng thống Mỹ diễn ra suôn sẻ, bất chấp những căng thẳng ban đầu.<br><br>Tổng thống Hàn Quốc Lee Jae-myung 
        ngày 25/8 đến Nhà Trắng gặp thượng đỉnh với Tổng thống Mỹ Donald Trump. Hợp tác thương mại và an ninh là nội dung ông Lee muốn tập trung thảo luận, bởi mối quan hệ đồng minh Mỹ - Hàn gần đây gặp nhiều thách thức do yếu tố 
        địa chính trị thay đổi.<br><br>Căng thẳng xuất hiện ngay trước khi cuộc gặp bắt đầu, với bài đăng của ông Trump trên mạng xã hội đe dọa ngừng hợp tác thương mại với Hàn Quốc. "Chuyện gì đang diễn ra ở Hàn Quốc thế? Có vẻ như 
        là một cuộc thanh trừng hoặc nổi dậy. Chúng ta không thể để điều đó xảy ra và không thể làm ăn ở đó", ông viết.<br><br>Ông đề cập những đợt khám xét của chính quyền Hàn Quốc vào các nhà thờ và căn cứ quân sự Mỹ, cho rằng 
        Seoul "không nên làm vậy". Bộ trưởng Tư pháp Hàn Quốc Jung Sung-ho cho rằng Tổng thống Mỹ và giới chức nước này đã "bóp méo thông tin" về Tổng thống Lee Jae-myung cùng đảng Tự do cầm quyền ở Hàn Quốc.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 3,
            'category_id' => 6,
            'title' => 'Động lực thúc đẩy thanh niên Nga tham chiến ở Ukraine',
            'slug' => 'the-gioi-dong-luc-thuc-day-thanh-nien-nga-tham-chien-o-ukraine',
            'excerpt' => 'Nhiều thanh niên Nga cho hay lòng yêu nước thúc đẩy họ ký hợp đồng tham chiến ở Ukraine, số khác bị thu hút bởi động lực tài chính hoặc cam kết về tự do.',
            'content' => 'Nhiều thanh niên Nga cho hay lòng yêu nước thúc đẩy họ ký hợp đồng tham chiến ở Ukraine, số khác bị thu hút bởi động lực tài chính hoặc cam kết về tự do.<br><br>Khi Tổng thống Nga Vladimir Putin ra 
        lệnh phát động chiến dịch ở Ukraine vào tháng 2/2022, Ivan Chenin đã từ bỏ cuộc sống sinh viên thoải mái ở Moskva để đến vùng Donbass ở miền đông Ukraine làm tình nguyện viên cung cấp hàng viện trợ nhân đạo tại Donetsk 
        và Lugansk, những vùng đất mà Nga gọi là "lãnh thổ mới".<br><br>Sau khi trở về từ Donbass vào năm ngoái, Chenin quyết định nhập ngũ vào đơn vị tình nguyện "Thác Sấm" dưới dạng quân nhân chuyên nghiệp. "Tôi làm phi công điều 
        khiển máy bay không người lái (UAV) trinh sát", anh kể. "Nhiệm vụ của tôi là cảnh giới và trinh sát lãnh thổ đối phương".<br><br>Các quan chức Ukraine hồi tháng 4 cho hay quân đội Nga có kế hoạch tăng số lượng binh lính tham 
        chiến ở nước này thêm 150.000 người trong năm nay. Hồi đầu tháng, Phó cục trưởng Cục Tình báo Quân sự Ukraine Vadym Skibitsky đánh giá "kế hoạch tuyển quân của Nga đang được thực hiện với tốc độ ít nhất từ 105 đến 110% mỗi 
        tháng" nhằm hoàn thành chỉ tiêu vào cuối năm.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //---------------------------------------------------


        Post::create([
            'user_id' => 4,
            'category_id' => 7,
            'title' => 'Việt Nam chỉ có 13 loại túi nilon được chứng nhận xanh trong 2 năm',
            'slug' => 'viet-nam-chi-co-13-loai-tui-nilon-duoc-chung-nhan-xanh-trong-2-nam',
            'excerpt' => 'Túi nilon được chứng nhận “xanh” nếu làm từ nhựa tái chế hoặc phân hủy sinh học, nhưng số này tại Việt Nam còn ít ỏi bởi chưa được ưu đãi rõ ràng, khó cạnh tranh về giá với túi nilon thường.',
            'content' => 'Túi nilon được chứng nhận “xanh” nếu làm từ nhựa tái chế hoặc phân hủy sinh học, nhưng số này tại Việt Nam còn ít ỏi bởi chưa được ưu đãi rõ ràng, khó cạnh tranh về giá với túi nilon thường.<br><br>Nhãn xanh 
        hoặc sinh thái là công cụ chính sách nhằm khuyến khích doanh nghiệp và người dân chuyển đổi sang sản xuất, tiêu dùng loại sản phẩm thân thiện môi trường. Công cụ này được áp dụng thành công tại Hàn Quốc, Nhật Bản, Trung Quốc, 
        Thái Lan hay các nước châu Âu. Tại Nhật Bản, chỉ trong năm 2016, thị trường các sản phẩm nhãn xanh có quy mô tới 44 tỷ USD.<br><br>',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 4,
            'category_id' => 7,
            'title' => 'Mỹ bắt đầu thu thuế nhập khẩu 50% với hàng Ấn Độ',
            'slug' => 'my-bat-dau-thu-thue-nhap-khau-50-voi-hang-an-do',
            'excerpt' => 'Từ 0h01 ngày 27/8 (giờ Mỹ), thuế với hàng nhập khẩu từ Ấn Độ vào Mỹ sẽ được nâng lên 50%, từ mức 25% trước đó.',
            'content' => 'Từ 0h01 ngày 27/8 (giờ Mỹ), thuế với hàng nhập khẩu từ Ấn Độ vào Mỹ sẽ được nâng lên 50%, từ mức 25% trước đó.<br><br>Nền kinh tế lớn thứ 5 thế giới hiện là một trong những nước bị Mỹ 
        áp thuế cao nhất toàn cầu. Ngày 6/8, Tổng thống Mỹ Donald Trump đã ký sắc lệnh áp thêm 25% thuế hàng nhập khẩu từ Ấn Độ, với lý do nước này vẫn mua dầu Nga. Động thái này có thể đe dọa mối quan hệ của Mỹ với một trong 
        các đối tác thương mại quan trọng nhất của họ, đồng thời kéo giá nhiều mặt hàng lên cao.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 4,
            'category_id' => 7,
            'title' => 'Giá USD lên kịch trần',
            'slug' => 'gia-usd-len-kich-tran',
            'excerpt' => 'Các ngân hàng sáng nay tăng nhẹ giá USD lên hết biên độ, lên lại vùng đỉnh 25.536 đồng.',
            'content' => 'Các ngân hàng sáng nay tăng nhẹ giá USD lên hết biên độ, lên lại vùng đỉnh 25.536 đồng.<br><br>Sáng 27/4, Ngân hàng Nhà nước công bố tỷ giá trung tâm tại 25.273 đồng, đi ngang so với hôm qua. 
        Với biên độ 5% so với tỷ giá trung tâm, các ngân hàng thương mại được phép mua bán USD trong vùng 24.009 - 26.536 đồng.<br><br>Các ngân hàng thương mại sáng nay tăng nhẹ giá USD lên hết biên độ và lên lại vùng đỉnh. 
        So với đầu năm, mỗi USD ngân hàng hiện cao hơn 985 đồng, tương đương mức tăng hơn 3,85%.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 4,
            'category_id' => 7,
            'title' => 'VN-Index tiếp tục tăng',
            'slug' => 'vn-index-tiep-tuc-tang',
            'excerpt' => 'Bất chấp nhà đầu tư ngoại xả hàng quyết liệt, VN-Index vẫn tăng thêm 5 điểm nhờ "trụ đỡ" từ các cổ phiếu đầu ngành ngân hàng và chứng khoán.',
            'content' => 'Bất chấp nhà đầu tư ngoại xả hàng quyết liệt, VN-Index vẫn tăng thêm 5 điểm nhờ "trụ đỡ" từ các cổ phiếu đầu ngành ngân hàng và chứng khoán.<br><br>Sau phiên hồi phục mạnh hôm qua, tâm lý nhà đầu tư có dấu 
        hiệu hưng phấn trở lại. Điều này giúp VN-Index nhảy vọt trong những phút đầu phiên sáng nay, có thời điểm tích lũy gần 30 điểm, lên sát 1.700. Áp lực bán ở vùng giá cao khiến chỉ số thu hẹp dần biên độ tăng.<br><br>VN-Index giữ sắc 
        xanh suốt thời gian còn lại, sau đó đóng cửa gần 1.673 điểm, cao hơn tham chiếu 5 điểm. Chỉ số đại diện cho sàn TP HCM đi lên nhưng VN30 lại chốt phiên trong sắc đỏ bởi lực xả hàng mạnh tại nhiều cổ phiếu vốn đầu ngành.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //--------------------------------

        Post::create([
            'user_id' => 4,
            'category_id' => 8,
            'title' => 'Đeo niềng 5 năm, cô gái phát hiện 8 răng bị thủng lỗ',
            'slug' => 'deo-nieng-5-nam-co-gai-phat-hien-8-rang-bi-thung-lo',
            'excerpt' => 'Cô gái 20 tuổi phát hiện 8 răng thủng lỗ nghiêm trọng sau 5 năm đeo niềng do vệ sinh kém, bác sĩ cảnh báo nguy cơ tương tự ở bệnh nhân chỉnh nha.',
            'content' => 'Cô gái 20 tuổi phát hiện 8 răng thủng lỗ nghiêm trọng sau 5 năm đeo niềng do vệ sinh kém, bác sĩ cảnh báo nguy cơ tương tự ở bệnh nhân chỉnh nha.<br><br>Cô gái tên Huân Huân, ở Liêu Ninh, chia sẻ trên mạng xã hội 
        rằng cô niềng răng từ tháng 8/2020, với chi phí hơn 9.000 nhân dân tệ. Trong 3 năm đầu, cô phát hiện các đốm đen trên răng nhưng nha sĩ khuyên chờ tháo niềng rồi xử lý chung. Ngoài ra, Huân cảm nhận chiếc răng lệch không 
        về đúng vị trí, răng cửa bị hở tủy. Khi tìm lại bác sĩ điều trị, cô được biết người này đang nghỉ ốm và hứa sẽ xử lý sau khi họ hồi phục, nhưng mọi chuyện tiếp tục bị bỏ lửng.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 4,
            'category_id' => 9,
            'title' => 'Xe cứu thương chở bệnh nhân hấp hối thu 21 triệu đồng cho 200 km',
            'slug' => 'xe-cuu-thuong-cho-benh-nhan-hap-hoi-thu-21-trieu-dong-cho-200-km',
            'excerpt' => 'Sở Y tế Bắc Ninh yêu cầu Bệnh viện Đa khoa Bắc Ninh số 1 xác minh vụ gia đình ở Thái Nguyên bị thu phí 21 triệu đồng khi thuê xe cấp cứu vận chuyển bệnh nhân về quê, quãng đường khoảng 200 km.',
            'content' => 'Sở Y tế Bắc Ninh yêu cầu Bệnh viện Đa khoa Bắc Ninh số 1 xác minh vụ gia đình ở Thái Nguyên bị thu phí 21 triệu đồng khi thuê xe cấp cứu vận chuyển bệnh nhân về quê, quãng đường khoảng 200 km.<br><br>Hôm 27/8, 
        đại diện Sở Y tế Bắc Ninh cho biết bệnh viện đã tạm đình chỉ công tác ba nhân viên liên quan, gồm Nguyễn Thị Thiu (điều dưỡng trưởng kíp trực Khoa Hồi sức tích cực - Chống độc); Vũ Văn Giáp (lái xe chở bệnh nhân, Phòng Hành 
        chính quản trị) và Nguyễn Văn Thắng (điều dưỡng hộ tống, Khoa Hồi sức tích cực - Chống độc). Các cá nhân này được yêu cầu làm báo cáo tường trình đầy đủ về sự việc.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 4,
            'category_id' => 10,
            'title' => 'Bệnh tật rình rập sau dòng nước mưa lũ',
            'slug' => 'benh-tat-rinh-rap-sau-dong-nuoc-mua-lu',
            'excerpt' => 'Mưa lũ kéo dài tiềm ẩn nhiều mối nguy hiểm cho sức khỏe cộng đồng, trong đó người dân cần cẩn trọng bệnh da liễu, đường hô hấp, tiêu hóa đến các bệnh truyền nhiễm nguy hiểm.',
            'content' => 'Mưa lũ kéo dài tiềm ẩn nhiều mối nguy hiểm cho sức khỏe cộng đồng, trong đó người dân cần cẩn trọng bệnh da liễu, đường hô hấp, tiêu hóa đến các bệnh truyền nhiễm nguy hiểm.<br><br>Từ đêm 25 đến sáng 26/8, Hà Nội 
        hứng chịu trận mưa lớn liên tục vượt khả năng thoát nước của hệ thống hạ tầng. Nhiều khu vực chưa được đầu tư đồng bộ khiến tình trạng úng ngập kéo dài, nước tràn vào chợ, nhà dân, làm tê liệt giao thông và đảo lộn cuộc sống 
        người dân trong nhiều giờ.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 4,
            'category_id' => 11,
            'title' => '7 sai lầm ăn sáng phổ biến khiến bạn già nhanh',
            'slug' => '7-sai-lam-an-sang-pho-bien-khien-ban-gia-nhanh',
            'excerpt' => 'Bỏ bữa, ăn nhiều đường, muối, chất béo bão hòa, thiếu protein và chất xơ, hoặc dùng đồ thừa có thể đẩy nhanh lão hóa và hại sức khỏe.',
            'content' => 'Bỏ bữa, ăn nhiều đường, muối, chất béo bão hòa, thiếu protein và chất xơ, hoặc dùng đồ thừa có thể đẩy nhanh lão hóa và hại sức khỏe.<br><br>Bác sĩ dinh dưỡng Lê Thảo Nguyên, Bệnh viện đa khoa quốc tế Nam Sài Gòn, cho biết sau một đêm ngủ dài, 
        cơ thể cần năng lượng để khởi động đồng hồ sinh học, ổn định đường huyết và hỗ trợ quá trình sửa chữa tế bào.<br><br>Nếu bỏ qua bữa sáng hoặc lựa chọn thực phẩm không phù hợp, mức đường huyết có thể dao động mạnh, khiến cho quá trình 
        chuyển hóa trong cơ thể bị rối loạn, hormone điều tiết không hoạt động hiệu quả. Hậu quả là cơ thể dễ mệt mỏi, chóng mặt, khả năng phục hồi tế bào suy giảm và lâu dần sẽ thúc đẩy quá trình lão hóa.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //-------------------
        Post::create([
            'user_id' => 4,
            'category_id' => 12,
            'title' => 'Bóng chuyền Việt Nam toàn thua ở giải thế giới',
            'slug' => 'bong-chuyen-viet-nam-toan-thua-o-giai-the-gioi',
            'excerpt' => 'Đội tuyển bóng chuyền nữ Việt Nam thua Kenya 0-3 (23-25, 22-25, 18-25) ở lượt cuối bảng G giải vô địch thế giới hôm 27/8.',
            'content' => 'Đội tuyển bóng chuyền nữ Việt Nam thua Kenya 0-3 (23-25, 22-25, 18-25) ở lượt cuối bảng G giải vô địch thế giới hôm 27/8.<br><br>Sau hai lượt trận đầu vòng bảng, tuyển Việt Nam và Kenya đều thua cả hai trận, 0-3 trước 
        Đức và 1-3 trước Ba Lan, cùng bị loại sớm. Cuộc đối đầu ở lượt cuối là cơ hội để một trong hai đội chia tay giải với trận thắng danh dự.<br><br>Kenya xếp thứ 23 trên bảng thứ bậc thế giới, kém Việt Nam một bậc và từng thua thầy trò Nguyễn 
        Tuấn Kiệt 1-3 ở trận giao hữu tại Hà Nội trước thềm giải thế giới. Tuy nhiên, trong lần tái đấu, các cô gái Việt Nam không thể lấn lướt đối thủ châu Phi.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 4,
            'category_id' => 13,
            'title' => 'Ai làm nên cuộc cách mạng kỹ thuật của bóng đá Nhật Bản?',
            'slug' => 'ai-lam-nen-cuoc-cach-mang-ky-thuat-cua-bong-da-nhat-ban',
            'excerpt' => 'Tuyển nam Nhật Bản đã bốn lần vô địch Asian Cup, tuyển nữ đăng quang World Cup 2011, trong khi giải J1 League được xếp hạng cao nhất châu Á. Đằng sau những thành công đó là dấu ấn của một người Mỹ.',
            'content' => 'Tuyển nam Nhật Bản đã bốn lần vô địch Asian Cup, tuyển nữ đăng quang World Cup 2011, trong khi giải J1 League được xếp hạng cao nhất châu Á. Đằng sau những thành công đó là dấu ấn của một người Mỹ.<br><br>Tom Byer, 
        năm nay 64 tuổi, đã sống ở Nhật Bản 40 năm và là một trong những người đặt nền móng cho sự phát triển bóng đá của đất nước này. Trong hàng chục năm, ông đã trực tiếp tổ chức hơn 2.000 sự kiện tại tất cả 47 tỉnh của đất nước mặt 
        trời mọc, góp phần biến một quốc gia từng không được chú ý trở thành một trong những nước có kỹ thuật bóng đá điêu luyện nhất thế giới.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Post::create([
            'user_id' => 4,
            'category_id' => 14,
            'title' => 'Sinner thắng dễ vòng một Mỹ Mở rộng',
            'slug' => 'sinner-thang-de-vong-mot-my-mo-rong',
            'excerpt' => 'ĐKVĐ Jannik Sinner khởi đầu ấn tượng tại Mỹ Mở rộng, khi thắng áp đảo Vit Kopriva, với tỉ số 6-1, 6-1, 6-2 hôm 26/8.',
            'content' => 'ĐKVĐ Jannik Sinner khởi đầu ấn tượng tại Mỹ Mở rộng, khi thắng áp đảo Vit Kopriva, với tỉ số 6-1, 6-1, 6-2 hôm 26/8.<br><br>Sau khi phải rút khỏi giải Masters 1000 tại Cincinnati vì vấn đề thể trạng, 
        Sinner trở lại mạnh mẽ ở Mỹ Mở rộng. Anh chỉ để thua bốn game trong trận, đều là các game đỡ bóng. Hạt giống số một cũng tận dụng bảy trong 10 break-point, để thắng sau 98 phút.<br><br>"Tôi đang đạt thể trạng tốt", 
        Sinner chia sẻ sau trận. "Hai buổi tập cuối giúp tôi rất nhiều. Tôi thực sự hài lòng với phong độ hiện tại".',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 4,
            'category_id' => 15,
            'title' => 'Lê Tuấn Minh thắng Carlsen nhờ nước thí xe',
            'slug' => 'le-tuan-minh-thang-carlsen-nho-nuoc-thi-xe',
            'excerpt' => 'Kỳ thủ số ba Việt Nam, Lê Tuấn Minh thí xe, để hạ số một thế giới Magnus Carlsen tại giải cờ chớp trực tuyến Titled Tuesday.',
            'content' => 'Kỳ thủ số ba Việt Nam, Lê Tuấn Minh thí xe, để hạ số một thế giới Magnus Carlsen tại giải cờ chớp trực tuyến Titled Tuesday.<br><br>Lê Tuấn Minh thắng 10, hòa một trong 11 ván tại giải. Bại tướng của anh 
        có những Đại kiện tướng như Viktor Bologan, Carlsen, Javokhir Sindarov, Parham Maghsoodloo, Alexander Grischuk, Axel Bachmann và Jeffery Xiong. Anh chỉ rơi điểm một ván gặp Arjun Erigaisi.<br><br>Với 10,5 trên 11 điểm 
        tối đa, Tuấn Minh thắng giải tuần này. Đứng sau anh là nhóm năm kỳ thủ cùng được 9 điểm, trong đó có Maghsoodloo hay Dmitry Andreikin.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //-----------------------

        Post::create([
            'user_id' => 5,
            'category_id' => 16,
            'title' => 'Cuộc đời Shakespeare lên màn ảnh rộng',
            'slug' => 'cuoc-doi-shakespeare-len-man-anh-rong',
            'excerpt' => '"Hamnet" - dựa trên tiểu thuyết về nỗi đau mất con của Shakespeare - do đạo diễn đoạt Oscar Chloé Zhao thực hiện, sẽ công chiếu vào tháng 11.',
            'content' => '"Hamnet" - dựa trên tiểu thuyết về nỗi đau mất con của Shakespeare - do đạo diễn đoạt Oscar Chloé Zhao thực hiện, sẽ công chiếu vào tháng 11.<br><br>Tiểu thuyết Hamnet của nhà văn người Ireland Maggie 
        Farrell phát hành năm 2020. Nội dung lấy cảm hứng từ cái chết của Hamnet - con trai 11 tuổi của William Shakespeare - và mối liên hệ với vở kịch Hamlet ra đời vài năm sau đó. Tiểu thuyết được giới phê bình ca ngợi bởi giọng văn 
        giàu cảm xúc, cách kết hợp lịch sử và tưởng tượng, khắc họa bi kịch với góc nhìn gần gũi. Hamnet giành Giải thưởng Women Prize for Fiction năm 2020, được vinh danh Tiểu thuyết của năm tại Giải thưởng văn học Dalkey 2021.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 5,
            'category_id' => 16,
            'title' => "Mỹ nữ '4.000 năm có một' diện váy của NTK Việt",
            'slug' => 'my-nu-4000-nam-co-mot-dien-vay-cua-ntk-viet',
            'excerpt' => 'Diễn viên Cúc Tịnh Y, được mệnh danh mỹ nữ "4.000 năm có một", khoe dáng mảnh mai trong đầm 850 USD của Trà Linh.',
            'content' => '"Diễn viên Cúc Tịnh Y, được mệnh danh mỹ nữ "4.000 năm có một", khoe dáng mảnh mai trong đầm 850 USD của Trà Linh.<br><br>Trong chiến dịch quảng bá cho một thương hiệu mỹ phẩm được công bố tuần qua, 
        Cúc Tịnh Y ghi điểm với bộ đầm lụa bất đối xứng đỏ rượu - một trong những tông màu hot nhất Thu Đông năm nay. Thiết kế bằng satin cao cấp, dáng quây ngực, nhấn bằng mảnh lụa dài quấn qua cổ tạo thành choker, giúp diễn viên 
        khoe xương quai xanh gợi cảm. Người đẹp kết hợp kiểu tóc búi gọn, đeo trang sức hoa tai vàng, trang điểm trong suốt.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 5,
            'category_id' => 16,
            'title' => "Concert 'Việt Nam trong tôi' diễn ra dưới cơn mưa",
            'slug' => 'concert-viet-nam-trong-toi-dien-ra-duoi-con-mua',
            'excerpt' => 'Hàng nghìn khán giả cổ vũ Hòa Minzy, Soobin và nhiều ca sĩ ở đêm "Việt Nam trong tôi" - concert hướng về người miền Trung đang hứng chịu thiên tai.',
            'content' => '"Hàng nghìn khán giả cổ vũ Hòa Minzy, Soobin và nhiều ca sĩ ở đêm "Việt Nam trong tôi" - concert hướng về người miền Trung đang hứng chịu thiên tai.<br><br>Diễn ra trong điều kiện thời tiết khó khăn, 
        chương trình Việt Nam trong tôi không chỉ là đêm nhạc mà còn là dịp ban tổ chức, các ca sĩ và hàng nghìn khán giả thể hiện tấm lòng sẻ chia cùng người miền Trung chịu hậu quả nặng nề của cơn bão số 5.<br><br>Qua hơn hai tiếng, 
        đêm nhạc nhận được số tiền ủng hộ 4,2 tỷ đồng. Đại diện ban tổ chức cho biết "toàn bộ số tiền sẽ được chuyển đến tận tay những người dân, góp phần giúp họ vượt qua giai đoạn đầy thử thách".',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 5,
            'category_id' => 16,
            'title' => 'Đan Mạch bỏ thuế sách',
            'slug' => 'dan-mach-bo-thue-sach',
            'excerpt' => 'Bộ trưởng Văn hóa Đan Mạch Jakob Engel-Schmidt nói bỏ 25% thuế VAT đối với sách "để chấm dứt cuộc khủng hoảng đọc”.',
            'content' => 'Bộ trưởng Văn hóa Đan Mạch Jakob Engel-Schmidt nói bỏ 25% thuế VAT đối với sách "để chấm dứt cuộc khủng hoảng đọc”.<br><br>Bộ trưởng Văn hóa Đan Mạch Jakob Engel-Schmidt công bố rằng Chính phủ nước này
        sẽ bãi bỏ thuế VAT 25% với sách, hôm 20/8. Động thái này được đưa ra trong bối cảnh ông gọi là "cuộc khủng hoảng đọc đã lan rộng trong những năm gần đây".<br><br>Cụ thể, theo báo cáo từ Tổ chức Hợp tác và Phát triển Kinh tế (OECD), 
        hiện 24% thanh thiếu niên 15 tuổi ở Đan Mạch không hiểu trọn vẹn một văn bản đơn giản, kỹ năng đọc sâu, phát hiện các tầng nghĩa ngầm ẩn suy giảm.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //-------------------

        Post::create([
            'user_id' => 5,
            'category_id' => 17,
            'title' => "Chủ dự án dùng nhiều sổ đỏ biệt thự của người dân đi 'cắm nợ'",
            'slug' => 'chu-du-an-dung-nhieu-so-do-biet-thu-cua-nguoi-dan-di-cam-no',
            'excerpt' => 'Hải Phòng- Tổng giám đốc Trần Huy Cường bị cáo buộc mang 205 sổ đỏ tại dự án Khu nhà ở Anh Dũng IV đi thế chấp, vay vốn ở nhiều ngân hàng lên tới 910 tỷ đồng.',
            'content' => 'Hải Phòng- Tổng giám đốc Trần Huy Cường bị cáo buộc mang 205 sổ đỏ tại dự án Khu nhà ở Anh Dũng IV đi thế chấp, vay vốn ở nhiều ngân hàng lên tới 910 tỷ đồng.<br><br>Công an Hải Phòng đã khởi tố, 
        tạm giam Trần Huy Cường, 42 tuổi, ở phường Gia Viên, về tội Lừa đảo chiếm đoạt tài sản.<br><br>Cường là Tổng giám đốc, Chủ tịch HĐQT Công ty cổ phần thương mại Thủy Nguyên. Từ năm 2003, công ty là chủ đầu tư 
        Dự án Anh Dũng IV, thuộc địa bàn phường Hưng Đạo hiện nay.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 5,
            'category_id' => 17,
            'title' => "Bắn chết người trong lúc mang súng 'đi dạo'",
            'slug' => 'ban-chet-nguoi-trong-luc-mang-sung-di-dao',
            'excerpt' => 'Quảng Trị- Hồ Ngọc Văn nổ súng vào anh Hồ Văn Triều ngay khi vừa xảy ra mâu thuẫn trên đường.',
            'content' => 'Quảng Trị- Hồ Ngọc Văn nổ súng vào anh Hồ Văn Triều ngay khi vừa xảy ra mâu thuẫn trên đường.<br><br>Ngày 27/8, Cơ quan Cảnh sát điều tra Công an tỉnh Quảng Trị tạm giữ hình sự Hồ Ngọc Văn, Hồ Văn Đan,
         Hồ Quang Đạt và Hồ Văn Phú, cùng trú tại xã Hiếu Giang, để điều tra về hành vi Giết người và Che giấu tội phạm.<br><br>Khoảng 19h ngày 25/8, trước khi đi chơi tại quốc lộ 9, Đạt đưa một khẩu súng ngắn cho Văn. Nhóm 
         4 người đi hai xe máy đến thôn Khe Hà, xã Hướng Hiệp thì dừng lại bên lề đường để sử dụng điện thoại.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 5,
            'category_id' => 17,
            'title' => 'Sới bạc núp bóng trang trại chăn nuôi',
            'slug' => 'soi-bac-nup-bong-trang-trai-chan-nuoi',
            'excerpt' => 'Hưng Yên- Sới bạc quy mô lớn, hoạt động tinh vi tại một trang trại có địa hình khó tiếp cận vừa bị phát hiện.',
            'content' => 'Hưng Yên- Sới bạc quy mô lớn, hoạt động tinh vi tại một trang trại có địa hình khó tiếp cận vừa bị phát hiện.<br><br>18 người bị bắt quả tang đánh bạc xóc đĩa khi cơ quan chức năng ập vào lúc 23h30 ngày 25/8.<br><br>Công 
        an tỉnh Hưng Yên thông tin để vào được sới, người chơi phải di chuyển bằng xe ôm, taxi hoặc đi bộ đến một điểm hẹn cách khoảng một km. Tại đây, người cảnh giới sẽ dùng xe máy chở từng con bạc vào bên trong.<br><br>Trang trại ở 
        thôn Thượng Thọ, xã Nguyễn Du, có đường độc đạo dẫn vào nhỏ hẹp, ngoằn ngoèo, được bảo vệ bởi hai lớp. Vòng ngoài luôn có ba người liên tục tuần tra trên các tuyến đường dẫn vào để cảnh báo từ xa. Vòng trong, một người 
        túc trực ngay tại cửa phòng đánh bạc, sẵn sàng báo động.',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Post::create([
            'user_id' => 5,
            'category_id' => 17,
            'title' => 'Hơn 900 chứng chỉ hành nghề y được cấp trái quy định',
            'slug' => 'hon-900-chung-chi-hanh-nghe-y-duoc-cap-trai-quy-dinh',
            'excerpt' => 'Cần Thơ- 920 hồ sơ đề nghị cấp chứng chỉ hành nghề y không đúng quy định, có dấu hiệu làm giả nhưng vẫn được ngành Y tế tỉnh Sóc Trăng cũ chấp thuận.',
            'content' => 'Cần Thơ- 920 hồ sơ đề nghị cấp chứng chỉ hành nghề y không đúng quy định, có dấu hiệu làm giả nhưng vẫn được ngành Y tế tỉnh Sóc Trăng cũ chấp thuận.<br><br>Thanh tra TP Cần Thơ ngày 27/8 đã chuyển hồ sơ, 
        tài liệu sai phạm tại Sở Y tế tỉnh Sóc Trăng cũ (hiện đã hợp nhất với Cần Thơ) sang Công an thành phố, kiến nghị điều tra dấu hiệu của các tội: Lợi dụng chức vụ, quyền hạn trong thi hành công vụ; Làm giả con dấu, 
        tài liệu của cơ quan, tổ chức; Sử dụng con dấu, tài liệu giả của cơ quan, tổ chức...',
            'featured_image' => '',
            'status' => 'published',
            'is_featured' => true,
            'views' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
