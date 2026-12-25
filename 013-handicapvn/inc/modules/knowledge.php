<?php
defined('ABSPATH') || exit;

const S224_TERMS = array(
    array('Việt vị', 'Luật và tình huống', 'Vị trí tấn công không hợp lệ khi đứng gần vạch cầu môn đối phương hơn cả bóng và hậu vệ áp chót lúc đồng đội chuyền.'),
    array('Phạt đền', 'Luật và tình huống', 'Cú sút từ chấm 11 m khi đội phòng ngự phạm lỗi phạt trực tiếp trong vòng cấm của mình.'),
    array('Đá phạt trực tiếp', 'Luật và tình huống', 'Quả phạt được sút thẳng vào lưới mà không cần chạm đồng đội.'),
    array('Đá phạt gián tiếp', 'Luật và tình huống', 'Quả phạt phải chạm thêm một cầu thủ khác thì bàn thắng mới được tính.'),
    array('Lợi thế', 'Luật và tình huống', 'Trọng tài cho trận tiếp tục sau lỗi vì đội bị phạm lỗi đang có tình huống tốt hơn.'),
    array('Bù giờ', 'Luật và tình huống', 'Số phút cộng thêm cuối mỗi hiệp để trả lại thời gian đã mất.'),
    array('Hiệp phụ', 'Luật và tình huống', 'Hai hiệp, mỗi hiệp 15 phút, đá khi trận loại trực tiếp còn hoà sau 90 phút.'),
    array('Luân lưu', 'Luật và tình huống', 'Loạt sút 11 m để chọn đội đi tiếp, mỗi đội năm lượt rồi tới từng lượt quyết định.'),
    array('VAR', 'Luật và tình huống', 'Tổ trọng tài xem lại video ở bốn loại tình huống: bàn thắng, phạt đền, thẻ đỏ trực tiếp và phạt nhầm người.'),
    array('Thẻ vàng', 'Luật và tình huống', 'Cảnh cáo cá nhân. Hai thẻ vàng trong một trận thành thẻ đỏ.'),
    array('Thẻ đỏ', 'Luật và tình huống', 'Truất quyền thi đấu, đội phải chơi thiếu người tới hết trận.'),
    array('Phản lưới nhà', 'Luật và tình huống', 'Cầu thủ đưa bóng vào lưới đội mình.'),
    array('Thủ môn', 'Vị trí trên sân', 'Người duy nhất được dùng tay trong vòng cấm của đội mình.'),
    array('Trung vệ', 'Vị trí trên sân', 'Hậu vệ đứng giữa, kèm trung phong và chặn bóng bổng.'),
    array('Hậu vệ biên', 'Vị trí trên sân', 'Hậu vệ đứng sát đường biên, ở nhiều đội còn lên tham gia tấn công.'),
    array('Hậu vệ quét', 'Vị trí trên sân', 'Hậu vệ đứng thấp nhất, bọc lót sau lưng đồng đội. Ngày nay ít đội dùng.'),
    array('Tiền vệ trụ', 'Vị trí trên sân', 'Tiền vệ đứng trước hàng thủ, thu hồi bóng và giữ vị trí.'),
    array('Tiền vệ con thoi', 'Vị trí trên sân', 'Tiền vệ di chuyển liên tục giữa hai vòng cấm.'),
    array('Tiền vệ kiến thiết', 'Vị trí trên sân', 'Người chuyền bóng tạo cơ hội, thường đứng sau tiền đạo.'),
    array('Tiền đạo cánh', 'Vị trí trên sân', 'Tiền đạo chơi sát biên, đi bóng hoặc cắt vào trong.'),
    array('Trung phong', 'Vị trí trên sân', 'Tiền đạo đứng cao nhất, nhiệm vụ chính là ghi bàn.'),
    array('Số 9 ảo', 'Vị trí trên sân', 'Trung phong lùi sâu để kéo trung vệ ra khỏi vị trí.'),
    array('Pressing', 'Lối chơi', 'Áp sát ngay khi đối phương có bóng để buộc họ chuyền hỏng.'),
    array('Phản công', 'Lối chơi', 'Chuyển nhanh từ phòng ngự sang tấn công khi đối phương chưa kịp về.'),
    array('Phòng ngự khu vực', 'Lối chơi', 'Mỗi người giữ một khoảng sân thay vì theo một đối thủ.'),
    array('Kèm người', 'Lối chơi', 'Mỗi hậu vệ theo sát một đối thủ được giao.'),
    array('Bẫy việt vị', 'Lối chơi', 'Hàng thủ cùng dâng lên đúng lúc để đẩy tiền đạo đối phương vào thế việt vị.'),
    array('Chọc khe', 'Lối chơi', 'Đường chuyền xuyên qua khoảng trống giữa các hậu vệ.'),
    array('Tạt bóng', 'Lối chơi', 'Chuyền từ biên vào trước khung thành.'),
    array('Bóng chết', 'Lối chơi', 'Tình huống bóng dừng: phạt góc, đá phạt, ném biên, phạt đền.'),
    array('Đá tổ', 'Lối chơi', 'Bài phối hợp tập sẵn cho tình huống bóng chết.'),
    array('Kiểm soát bóng', 'Lối chơi', 'Tỷ lệ thời gian hoặc số đường chuyền của một đội so với cả trận.'),
    array('xG', 'Số liệu', 'Bàn thắng kỳ vọng. Mỗi cú sút được gán xác suất thành bàn dựa trên vị trí và tình huống.'),
    array('Sút trúng đích', 'Số liệu', 'Cú sút vào lưới hoặc buộc thủ môn, hậu vệ cuối cùng phải cản.'),
    array('Kiến tạo', 'Số liệu', 'Đường chuyền cuối cùng dẫn tới bàn thắng.'),
    array('Sạch lưới', 'Số liệu', 'Trận mà đội không để thủng lưới.'),
    array('Hiệu số', 'Số liệu', 'Số bàn thắng trừ số bàn thua, dùng để xếp hạng khi bằng điểm.'),
    array('Cú đúp', 'Số liệu', 'Hai bàn của một cầu thủ trong một trận.'),
    array('Hat-trick', 'Số liệu', 'Ba bàn của một cầu thủ trong một trận.'),
    array('Phong độ', 'Số liệu', 'Kết quả các trận gần nhất, thường xem năm hoặc sáu trận.'),
    array('Lượt đi, lượt về', 'Giải đấu', 'Hai trận giữa hai đội, mỗi đội một lần đá sân nhà.'),
    array('Vòng bảng', 'Giải đấu', 'Giai đoạn các đội cùng bảng đá vòng tròn để chọn suất đi tiếp.'),
    array('Vòng phân hạng', 'Giải đấu', 'Thể thức các cúp châu Âu từ mùa 2024/25: mọi đội nằm chung một bảng xếp hạng.'),
    array('Play-off', 'Giải đấu', 'Cặp trận quyết định suất đi tiếp, thăng hạng hoặc trụ hạng.'),
    array('Trụ hạng', 'Giải đấu', 'Giữ được suất chơi ở hạng đấu hiện tại cho mùa sau.'),
    array('Derby', 'Giải đấu', 'Trận giữa hai đội cùng thành phố hoặc cùng vùng.'),
    array('Siêu cúp', 'Giải đấu', 'Trận giữa nhà vô địch giải quốc gia và nhà vô địch cúp.'),
    array('1X2', 'Đọc tỷ lệ', 'Ba kết quả sau 90 phút: 1 là chủ nhà thắng, X là hoà, 2 là khách thắng.'),
    array('Chấp châu Á', 'Đọc tỷ lệ', 'Đội mạnh bị trừ trước một số bàn khi tính kết quả, ví dụ 0.5 hoặc 1.25.'),
    array('Đồng banh', 'Đọc tỷ lệ', 'Mức chấp 0: hoà thì không bên nào hơn.'),
    array('Tài xỉu', 'Đọc tỷ lệ', 'So tổng số bàn của trận với một mốc, ví dụ 2.5. Trên mốc là tài, dưới mốc là xỉu.'),
    array('Giá thập phân', 'Đọc tỷ lệ', 'Con số nhân với mỗi đồng đặt, đã tính cả tiền gốc. Giá 2.00 ứng với khoảng 50% khi chưa trừ phần lợi nhuận.'),
    array('Xác suất ngầm', 'Đọc tỷ lệ', 'Một chia cho giá thập phân. Cộng các cửa lại thường lớn hơn 100% vì có phần lợi nhuận.'),
    array('Biến động giá', 'Đọc tỷ lệ', 'Giá thay đổi từ lúc mở cửa tới giờ bóng lăn do tin đội hình hoặc dòng tiền.'),
);

function s224_view_terms(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sets = array();
    foreach (S224_TERMS as [$word, $group, $text]) {
        $sets[$group][] = array($word, $text);
    }
    $html = '';
    foreach ($sets as $group => $items) {
        $rows = '';
        foreach ($items as [$word, $text]) {
            $rows .= '<div data-find="' . esc_attr(remove_accents(mb_strtolower($word . ' ' . $text))) . '"><dt>' . esc_html($word) . '</dt><dd>' . esc_html($text) . '</dd></div>';
        }
        $html .= '<section class="s224-term-set" id="' . esc_attr(s224_slug((string) $group)) . '" data-group><h2>' . esc_html((string) $group) . '</h2><dl class="s224-terms">' . $rows . '</dl></section>';
    }
    return array('html' => '<div data-board><div class="s224-sieve"><label class="s224-sieve-find">' . s224_icon('search', 18) . '<span class="s224-sr">Tìm thuật ngữ</span><input type="search" data-find-input placeholder="Tìm trong ' . count(S224_TERMS) . ' thuật ngữ" autocomplete="off"></label></div>' . $html . '<p class="s224-scoreboard-none" data-none hidden>Không có thuật ngữ nào khớp.</p></div>', 'ttl' => DAY_IN_SECONDS);
}
