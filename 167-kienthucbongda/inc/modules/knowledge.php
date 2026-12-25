<?php
defined('ABSPATH') || exit;

const S298_TERMS = array(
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

const S298_SHAPES = array(
    '4-3-3' => array(array(1, 4, 3, 3), 'Ba tiền đạo trải rộng, hai cánh kéo giãn hàng thủ đối phương. Ba tiền vệ phải chạy nhiều vì hai biên ít lùi về.'),
    '4-2-3-1' => array(array(1, 4, 2, 3, 1), 'Hai tiền vệ trụ che trước hàng thủ, ba tiền vệ tấn công chơi sau một trung phong. Dễ chuyển sang 4-4-2 khi mất bóng.'),
    '4-4-2' => array(array(1, 4, 4, 2), 'Hai hàng bốn người đứng gần nhau, khoảng cách các tuyến ngắn. Điểm yếu là dễ thiếu người ở giữa sân khi gặp sơ đồ ba tiền vệ.'),
    '3-5-2' => array(array(1, 3, 5, 2), 'Ba trung vệ cho phép hai cầu thủ chạy biên dâng cao. Khoảng trống sau lưng họ là nơi đối thủ hay đánh vào.'),
    '3-4-3' => array(array(1, 3, 4, 3), 'Pressing cao với ba người ngay tuyến đầu. Hai tiền vệ giữa phải bao phạm vi rộng.'),
    '5-3-2' => array(array(1, 5, 3, 2), 'Hàng thủ năm người khoá hai biên, phản công bằng hai tiền đạo. Đội chơi sơ đồ này thường nhường bóng.'),
    '4-1-4-1' => array(array(1, 4, 1, 4, 1), 'Một tiền vệ trụ đứng giữa hai tuyến để bọc lót. Trung phong dễ bị cô lập nếu hàng tiền vệ dâng chậm.'),
    '4-5-1' => array(array(1, 4, 5, 1), 'Đông người giữa sân để cắt đường chuyền. Cần tiền vệ biên đủ nhanh để hỗ trợ trung phong khi có bóng.'),
);

const S298_LAWS = array(
    array('Sân thi đấu', 'Sân hình chữ nhật. Trận quốc tế dùng sân dài 100 tới 110 m, rộng 64 tới 75 m. Khung thành rộng 7,32 m, cao 2,44 m.'),
    array('Bóng', 'Bóng hình cầu, chu vi 68 tới 70 cm, nặng 410 tới 450 g lúc bắt đầu trận.'),
    array('Cầu thủ', 'Mỗi đội có tối đa 11 người trên sân, trong đó một thủ môn. Trận không được bắt đầu hoặc tiếp tục nếu một đội còn dưới 7 người.'),
    array('Trang bị', 'Áo, quần, tất, bọc ống chân và giày là bắt buộc. Không đeo trang sức.'),
    array('Trọng tài', 'Trọng tài chính có toàn quyền áp dụng luật. Quyết định về tình huống trên sân là cuối cùng khi trận đã tiếp tục.'),
    array('Các trọng tài khác', 'Hai trợ lý báo bóng ra ngoài, việt vị và thay người. Giải có VAR thì có thêm trọng tài video.'),
    array('Thời gian', 'Hai hiệp, mỗi hiệp 45 phút, nghỉ giữa hiệp không quá 15 phút. Thời gian mất được bù cuối mỗi hiệp.'),
    array('Bắt đầu và tiếp tục', 'Đội thắng tung đồng xu chọn sân hoặc quyền giao bóng. Giao bóng có thể đá theo mọi hướng.'),
    array('Bóng trong và ngoài cuộc', 'Bóng chỉ ra ngoài khi toàn bộ quả bóng đã qua hẳn vạch, dù lăn hay bay.'),
    array('Xác định kết quả', 'Bàn thắng hợp lệ khi toàn bộ quả bóng qua vạch cầu môn giữa hai cột, dưới xà. Cần phân thắng bại thì dùng hiệp phụ, luân lưu.'),
    array('Việt vị', 'Cầu thủ ở nửa sân đối phương, gần vạch cầu môn hơn cả bóng và hậu vệ áp chót, sẽ phạm lỗi nếu tham gia tình huống. Không có việt vị từ quả ném biên, phát bóng và phạt góc.'),
    array('Lỗi và thái độ sai', 'Lỗi nặng bị phạt trực tiếp hoặc phạt đền. Thẻ vàng để cảnh cáo, thẻ đỏ để truất quyền thi đấu. Hai thẻ vàng thành một thẻ đỏ.'),
    array('Đá phạt', 'Phạt trực tiếp được sút thẳng vào lưới. Phạt gián tiếp phải chạm thêm một cầu thủ khác. Đối phương đứng cách bóng ít nhất 9,15 m.'),
    array('Phạt đền', 'Bóng đặt cách vạch cầu môn 11 m. Thủ môn phải có ít nhất một phần bàn chân trên hoặc ngang vạch khi bóng được đá.'),
    array('Ném biên', 'Ném bằng hai tay, từ sau qua đầu, hai chân chạm đất ở trên hoặc ngoài vạch biên. Không ghi bàn trực tiếp từ ném biên.'),
    array('Phát bóng', 'Đặt bóng trong khu cầu môn. Bóng vào cuộc ngay khi được đá và di chuyển rõ ràng.'),
    array('Phạt góc', 'Bóng đặt trong cung góc sân. Có thể ghi bàn trực tiếp vào lưới đối phương từ quả phạt góc.'),
);

const S298_CHAMPIONS = array(
    'World Cup' => array(1, array(2022 => array('Argentina', 'Pháp'), 2018 => array('Pháp', 'Croatia'), 2014 => array('Đức', 'Argentina'), 2010 => array('Tây Ban Nha', 'Hà Lan'), 2006 => array('Ý', 'Pháp'), 2002 => array('Brazil', 'Đức'), 1998 => array('Pháp', 'Brazil'), 1994 => array('Brazil', 'Ý'), 1990 => array('Tây Đức', 'Argentina'), 1986 => array('Argentina', 'Tây Đức'), 1982 => array('Ý', 'Tây Đức'), 1978 => array('Argentina', 'Hà Lan'), 1974 => array('Tây Đức', 'Hà Lan'), 1970 => array('Brazil', 'Ý'), 1966 => array('Anh', 'Tây Đức'), 1962 => array('Brazil', 'Tiệp Khắc'), 1958 => array('Brazil', 'Thuỵ Điển'), 1954 => array('Tây Đức', 'Hungary'), 1950 => array('Uruguay', 'Brazil'), 1938 => array('Ý', 'Hungary'), 1934 => array('Ý', 'Tiệp Khắc'), 1930 => array('Uruguay', 'Argentina'))),
    'Euro' => array(4, array(2024 => array('Tây Ban Nha', 'Anh'), 2020 => array('Ý', 'Anh'), 2016 => array('Bồ Đào Nha', 'Pháp'), 2012 => array('Tây Ban Nha', 'Ý'), 2008 => array('Tây Ban Nha', 'Đức'), 2004 => array('Hy Lạp', 'Bồ Đào Nha'), 2000 => array('Pháp', 'Ý'), 1996 => array('Đức', 'Cộng hoà Séc'), 1992 => array('Đan Mạch', 'Đức'), 1988 => array('Hà Lan', 'Liên Xô'), 1984 => array('Pháp', 'Tây Ban Nha'), 1980 => array('Tây Đức', 'Bỉ'), 1976 => array('Tiệp Khắc', 'Tây Đức'), 1972 => array('Tây Đức', 'Liên Xô'), 1968 => array('Ý', 'Nam Tư'), 1964 => array('Tây Ban Nha', 'Liên Xô'), 1960 => array('Liên Xô', 'Nam Tư'))),
    'Cúp C1 châu Âu từ năm 2000' => array(2, array(2025 => array('Paris Saint-Germain', 'Inter'), 2024 => array('Real Madrid', 'Dortmund'), 2023 => array('Manchester City', 'Inter'), 2022 => array('Real Madrid', 'Liverpool'), 2021 => array('Chelsea', 'Manchester City'), 2020 => array('Bayern Munich', 'Paris Saint-Germain'), 2019 => array('Liverpool', 'Tottenham'), 2018 => array('Real Madrid', 'Liverpool'), 2017 => array('Real Madrid', 'Juventus'), 2016 => array('Real Madrid', 'Atlético Madrid'), 2015 => array('Barcelona', 'Juventus'), 2014 => array('Real Madrid', 'Atlético Madrid'), 2013 => array('Bayern Munich', 'Dortmund'), 2012 => array('Chelsea', 'Bayern Munich'), 2011 => array('Barcelona', 'Manchester United'), 2010 => array('Inter', 'Bayern Munich'), 2009 => array('Barcelona', 'Manchester United'), 2008 => array('Manchester United', 'Chelsea'), 2007 => array('AC Milan', 'Liverpool'), 2006 => array('Barcelona', 'Arsenal'), 2005 => array('Liverpool', 'AC Milan'), 2004 => array('Porto', 'Monaco'), 2003 => array('AC Milan', 'Juventus'), 2002 => array('Real Madrid', 'Leverkusen'), 2001 => array('Bayern Munich', 'Valencia'), 2000 => array('Real Madrid', 'Valencia'))),
);

function s298_view_laws(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    foreach (S298_LAWS as $i => [$name, $text]) {
        $html .= '<li><h2>' . esc_html($name) . '</h2><p>' . esc_html($text) . '</p></li>';
    }
    return array('html' => '<ol class="s298-laws">' . $html . '</ol><p class="s298-guideline">Tóm tắt 17 điều trong luật bóng đá do IFAB ban hành. Bản đầy đủ và cập nhật từng mùa nằm trên trang của IFAB.</p>', 'ttl' => DAY_IN_SECONDS);
}

function s298_shape(array $lines): string
{
    $dots = '';
    $n = count($lines);
    foreach ($lines as $i => $count) {
        for ($k = 0; $k < $count; $k++) {
            $dots .= '<circle cx="' . round(($k + 1) * 200 / ($count + 1), 1) . '" cy="' . round(270 - $i * 235 / max(1, $n - 1), 1) . '" r="9"/>';
        }
    }
    return '<svg class="s298-shape" viewBox="0 0 200 290" role="img" aria-label="' . esc_attr('Sơ đồ ' . implode('-', array_slice($lines, 1))) . '"><path class="s298-shape-lines" d="M4 4h192v282H4zM4 145h192M60 4v34h80V4M60 286v-34h80v34" fill="none"/><circle class="s298-shape-lines" cx="100" cy="145" r="26" fill="none"/>' . $dots . '</svg>';
}

function s298_shape_use(): array
{
    $count = $wins = array();
    foreach (array(0, -1) as $shift) {
        $items = s298_event_pick(s298_fb_day(s298_day($shift))['items'], 'ft');
        usort($items, fn ($a, $b) => $b['hot'] <=> $a['hot']);
        $items = array_slice($items, 0, 8);
        S298_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
        foreach ($items as $e) {
            $m = s298_fb_match((int) $e['league']['id'], (int) $e['id']);
            S298_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
            foreach ($m['event'] ? $m['lineups'] : array() as $side => $set) {
                if ($set['shape'] !== '') {
                    $count[$set['shape']] = ($count[$set['shape']] ?? 0) + 1;
                    $wins[$set['shape']] = ($wins[$set['shape']] ?? 0) + ($e[$side]['win'] ? 1 : 0);
                }
            }
        }
    }
    arsort($count);
    return array('count' => $count, 'wins' => $wins);
}

function s298_view_shapes(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    foreach (S298_SHAPES as $name => [$lines, $text]) {
        $html .= '<article class="s298-shape-card" id="' . esc_attr('so-do-' . $name) . '">' . s298_shape($lines) . '<div><h2>' . esc_html((string) $name) . '</h2><p>' . esc_html($text) . '</p></div></article>';
    }
    $use = s298_shape_use();
    $sum = array_sum($use['count']);
    $bars = '';
    foreach (array_slice($use['count'], 0, 8, true) as $shape => $n) {
        $bars .= s298_meter(100 * $n / $sum, (string) $shape, $n . ' đội, thắng ' . $use['wins'][$shape]);
    }
    return array('html' => s298_section('Các đội vừa ra sân với sơ đồ nào', $bars !== '' ? $bars . '<p class="s298-guideline">Đếm từ đội hình của các trận lớn hôm qua và hôm nay.</p>' : '') . '<div class="s298-shape-cards">' . $html . '</div>', 'ttl' => 3600);
}

function s298_final_now(int $league, int $season): array
{
    $last = array();
    foreach (s298_fb_league($league, $season)['items'] as $e) {
        $last = $e['state'] === 'ft' && $e['round'] === 'Chung kết' ? $e : $last;
    }
    if (!$last) {
        return array();
    }
    $won = $last['home']['win'] ? 'home' : 'away';
    return array($last[$won]['name'], $last[$won === 'home' ? 'away' : 'home']['name'], s298_event_score($last, '-') . ($last['note'] !== '' && str_starts_with($last['note'], 'Luân lưu') ? ', ' . mb_strtolower($last['note']) : ''));
}

function s298_view_champions(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    $fresh = array(1 => array(2026 => 2026), 2 => array(2026 => 2025));
    foreach (S298_CHAMPIONS as $name => [$league, $rows]) {
        $out = array();
        foreach ($fresh[$league] ?? array() as $year => $season) {
            $final = s298_final_now($league, $season);
            if ($final) {
                $out[] = array((string) $year, '<b>' . esc_html($final[0]) . '</b>', esc_html($final[1]), esc_html($final[2]));
            }
        }
        foreach ($rows as $year => [$first, $second]) {
            $out[] = array((string) $year, '<b>' . esc_html($first) . '</b>', esc_html($second), '–');
        }
        $count = array_count_values(str_replace('Tây Đức', 'Đức', array_column($rows, 0)));
        if ($out && $out[0][3] !== '–') {
            $top = wp_strip_all_tags($out[0][1]);
            $top = array('Spain' => 'Tây Ban Nha', 'Paris Saint Germain' => 'Paris Saint-Germain')[$top] ?? $top;
            $count[$top] = ($count[$top] ?? 0) + 1;
            $out[0][1] = '<b>' . esc_html($top) . '</b>';
        }
        arsort($count);
        $max = max($count);
        $bars = '';
        foreach (array_slice($count, 0, 6, true) as $team => $n) {
            $bars .= s298_meter(100 * $n / $max, (string) $team, $n . ' lần');
        }
        $html .= s298_section((string) $name, '<div class="s298-two"><div>' . s298_table(array('Năm', 'Vô địch', 'Á quân', 'Tỷ số'), $out) . '</div><div>' . $bars . '</div></div>');
    }
    return array('html' => $html . '<p class="s298-guideline">Tỷ số chỉ ghi cho các trận chung kết có trong nguồn dữ liệu của trang.</p>', 'ttl' => DAY_IN_SECONDS);
}
