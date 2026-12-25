<?php
defined('ABSPATH') || exit;

const S162_STORE = '134-mega-6-45';
const S162_SITE = array(
    'brand' => 'Sáu Bốn Lăm',
    'color' => '#ffffff',
    'title' => 'Kết quả Mega 6/45 theo mã kỳ | Sáu Bốn Lăm',
    'desc' => 'Lùi từng kỳ trên lồng bóng, tra sáu số theo ngày và so từng dòng vé với danh sách có số trùng.',
    'about' => 'Sáu Bốn Lăm cho bạn xem lại các kỳ Mega 6/45 như nhìn vào lồng cầu. Hình lồng cầu là minh hoạ; số bóng lấy từ kết quả đã công bố.',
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
    'views' => array(
        'mega645' => array(
            'page' => 'ket-qua-mega-6-45',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'mega645',
            ),
        ),
        'vl-stats' => array(
            'page' => 'thong-ke-mega-6-45',
            'view' => 'vl-stats',
            'args' => array(
                'game' => 'mega645',
            ),
        ),
        'vl-check' => array(
            'page' => 'do-so-mega-6-45',
            'view' => 'vl-check',
            'args' => array(
                'game' => 'mega645',
            ),
        ),
        'lot-schedule' => array(
            'page' => 'lich-quay',
        ),
        'vl-list' => array(
            'page' => 'cac-loai-ve',
        ),
        'power655' => array(
            'page' => 'ket-qua-power-6-55',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'power655',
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
    'content' => 'd039c3d8981e',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
