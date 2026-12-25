<?php
defined('ABSPATH') || exit;

function s138_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s138_contact_form(), 'ttl' => -1);
}

function s138_view_source(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $names = array('football' => array('Bóng đá', 'Lịch, tỷ số, bảng xếp hạng, đội hình và số liệu trận'), 'video' => array('Video bóng đá', 'Danh sách video trên YouTube của chủ sở hữu'), 'sports' => array('Thể thao khác', 'Lịch và tỷ số theo ngày, giữ khoảng bốn ngày quanh hôm nay'), 'esports' => array('Thể thao điện tử', 'Trận, giải, kết quả từng ván'), 'lottery' => array('Xổ số', 'Kết quả ba miền và các loại vé Vietlott'));
    $rows = array();
    foreach (S138_SITE['feeds'] as $feed) {
        $rows[] = array($names[$feed][0], $names[$feed][1]);
    }
    $feed = S138_Feed::get(str_replace('{day}', str_replace('-', '', s138_day()), S138_SITE['probe']));
    $state = array('ok' => 'Đang đọc được', 'stale' => 'Đang gián đoạn, dùng bản lưu', 'missing' => 'Nguồn báo chưa có dữ liệu', 'error' => 'Không kết nối được')[$feed['state']];
    return array('html' => s138_numbers(array(array('Nguồn', 'api.383.im'), array('Tình trạng', $state), array('Lần đọc gần nhất', $feed['at'] ? s138_time('H:i d/m/Y', $feed['at']) : 'Chưa có'), array('Múi giờ', 'Việt Nam, UTC+7')))
        . s138_section('Trang này đọc những gì', s138_table(array('Nhóm dữ liệu', 'Nội dung'), $rows))
        . s138_section('Khi nguồn gặp sự cố', '<p>Trang hiện bản đã lưu kèm giờ lưu. Nếu chưa có bản lưu, trang báo rõ là chưa đọc được nguồn. Không có số liệu nào được điền tay.</p>'), 'index' => false, 'ttl' => 300);
}
