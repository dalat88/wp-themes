<?php
defined('ABSPATH') || exit;

const S166_STORE = '063-keno';
const S166_SITE = array(
    'brand' => 'Tám Phút',
    'color' => '#0c0f1d',
    'title' => 'Tám Phút tra kết quả Keno theo mã kỳ',
    'desc' => 'Tìm đúng kỳ trên vé, xem hai mươi số được đánh dấu và kiểm tra khi đồng hồ đã qua giờ quay.',
    'about' => 'Tám Phút đọc kết quả Keno và đặt lên bảng 80 số để bạn so vé. Trang không bán vé, không nhận đặt số và không gợi ý số.',
    'load' => array(
        'helpers',
        'api',
        'setup',
        'assets',
        'cache',
        'routes',
        'seo',
        'modules/states',
        'modules/kit',
        'modules/posts',
        'modules/contact',
        'modules/lottery',
        'modules/views-common',
        'modules/views-lottery',
        'modules/look',
    ),
    'feeds' => array(
        'lottery',
    ),
    'probe' => 'lottery/live.json',
    'warm' => array(
        'feeds' => array(
            'lottery/vietlott/bingo18.json',
            'lottery/vietlott/keno.json',
            'lottery/vietlott/lotto535.json',
            'lottery/vietlott/mega645.json',
            'lottery/vietlott/power655.json',
        ),
    ),
    'views' => array(
        'keno' => array(
            'page' => 'ket-qua-keno',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'keno',
            ),
        ),
        'vl-stats' => array(
            'page' => 'thong-ke-keno',
            'view' => 'vl-stats',
            'args' => array(
                'game' => 'keno',
            ),
        ),
        'vl-check' => array(
            'page' => 'do-so-keno',
            'view' => 'vl-check',
            'args' => array(
                'game' => 'keno',
            ),
        ),
        'lot-schedule' => array(
            'page' => 'lich-mo-thuong',
        ),
        'vl-list' => array(
            'page' => 'ket-qua-vietlott',
        ),
        'bingo18' => array(
            'page' => 'ket-qua-bingo18',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'bingo18',
            ),
        ),
        'lien-he' => array(
            'view' => 'contact',
            'page' => 'lien-he',
        ),
        'nguon-du-lieu' => array(
            'view' => 'source',
            'page' => 'nguon-du-lieu',
        ),
    ),
    'content' => '6383ba6dfca2',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
