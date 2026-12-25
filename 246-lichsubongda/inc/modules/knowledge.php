<?php
defined('ABSPATH') || exit;

const S300_LAWS = array(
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

const S300_CHAMPIONS = array(
    'World Cup' => array(1, array(2022 => array('Argentina', 'Pháp'), 2018 => array('Pháp', 'Croatia'), 2014 => array('Đức', 'Argentina'), 2010 => array('Tây Ban Nha', 'Hà Lan'), 2006 => array('Ý', 'Pháp'), 2002 => array('Brazil', 'Đức'), 1998 => array('Pháp', 'Brazil'), 1994 => array('Brazil', 'Ý'), 1990 => array('Tây Đức', 'Argentina'), 1986 => array('Argentina', 'Tây Đức'), 1982 => array('Ý', 'Tây Đức'), 1978 => array('Argentina', 'Hà Lan'), 1974 => array('Tây Đức', 'Hà Lan'), 1970 => array('Brazil', 'Ý'), 1966 => array('Anh', 'Tây Đức'), 1962 => array('Brazil', 'Tiệp Khắc'), 1958 => array('Brazil', 'Thuỵ Điển'), 1954 => array('Tây Đức', 'Hungary'), 1950 => array('Uruguay', 'Brazil'), 1938 => array('Ý', 'Hungary'), 1934 => array('Ý', 'Tiệp Khắc'), 1930 => array('Uruguay', 'Argentina'))),
    'Euro' => array(4, array(2024 => array('Tây Ban Nha', 'Anh'), 2020 => array('Ý', 'Anh'), 2016 => array('Bồ Đào Nha', 'Pháp'), 2012 => array('Tây Ban Nha', 'Ý'), 2008 => array('Tây Ban Nha', 'Đức'), 2004 => array('Hy Lạp', 'Bồ Đào Nha'), 2000 => array('Pháp', 'Ý'), 1996 => array('Đức', 'Cộng hoà Séc'), 1992 => array('Đan Mạch', 'Đức'), 1988 => array('Hà Lan', 'Liên Xô'), 1984 => array('Pháp', 'Tây Ban Nha'), 1980 => array('Tây Đức', 'Bỉ'), 1976 => array('Tiệp Khắc', 'Tây Đức'), 1972 => array('Tây Đức', 'Liên Xô'), 1968 => array('Ý', 'Nam Tư'), 1964 => array('Tây Ban Nha', 'Liên Xô'), 1960 => array('Liên Xô', 'Nam Tư'))),
    'Cúp C1 châu Âu từ năm 2000' => array(2, array(2025 => array('Paris Saint-Germain', 'Inter'), 2024 => array('Real Madrid', 'Dortmund'), 2023 => array('Manchester City', 'Inter'), 2022 => array('Real Madrid', 'Liverpool'), 2021 => array('Chelsea', 'Manchester City'), 2020 => array('Bayern Munich', 'Paris Saint-Germain'), 2019 => array('Liverpool', 'Tottenham'), 2018 => array('Real Madrid', 'Liverpool'), 2017 => array('Real Madrid', 'Juventus'), 2016 => array('Real Madrid', 'Atlético Madrid'), 2015 => array('Barcelona', 'Juventus'), 2014 => array('Real Madrid', 'Atlético Madrid'), 2013 => array('Bayern Munich', 'Dortmund'), 2012 => array('Chelsea', 'Bayern Munich'), 2011 => array('Barcelona', 'Manchester United'), 2010 => array('Inter', 'Bayern Munich'), 2009 => array('Barcelona', 'Manchester United'), 2008 => array('Manchester United', 'Chelsea'), 2007 => array('AC Milan', 'Liverpool'), 2006 => array('Barcelona', 'Arsenal'), 2005 => array('Liverpool', 'AC Milan'), 2004 => array('Porto', 'Monaco'), 2003 => array('AC Milan', 'Juventus'), 2002 => array('Real Madrid', 'Leverkusen'), 2001 => array('Bayern Munich', 'Valencia'), 2000 => array('Real Madrid', 'Valencia'))),
);

function s300_view_laws(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    foreach (S300_LAWS as $i => [$name, $text]) {
        $html .= '<li><h2>' . esc_html($name) . '</h2><p>' . esc_html($text) . '</p></li>';
    }
    return array('html' => '<ol class="s300-laws">' . $html . '</ol><p class="s300-clue">Tóm tắt 17 điều trong luật bóng đá do IFAB ban hành. Bản đầy đủ và cập nhật từng mùa nằm trên trang của IFAB.</p>', 'ttl' => DAY_IN_SECONDS);
}

function s300_final_now(int $league, int $season): array
{
    $last = array();
    foreach (s300_fb_league($league, $season)['items'] as $e) {
        $last = $e['state'] === 'ft' && $e['round'] === 'Chung kết' ? $e : $last;
    }
    if (!$last) {
        return array();
    }
    $won = $last['home']['win'] ? 'home' : 'away';
    return array($last[$won]['name'], $last[$won === 'home' ? 'away' : 'home']['name'], s300_event_score($last, '-') . ($last['note'] !== '' && str_starts_with($last['note'], 'Luân lưu') ? ', ' . mb_strtolower($last['note']) : ''));
}
