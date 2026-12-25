<?php
defined('ABSPATH') || exit;

const S161_STORE = '282-power-6-55';
const S161_SITE = array(
    'brand' => 'Sáu Năm Lăm',
    'color' => '#14110f',
    'title' => 'Power 6/55: hai mức Jackpot và kết quả mới nhất',
    'desc' => 'Power 6/55 kỳ mới nhất: sáu số chính, số thứ bảy, số tiền Jackpot 1 và Jackpot 2 ghi đủ từng đồng. Xem đường tăng của Jackpot và số lần ra của 55 số.',
    'about' => 'Sáu Năm Lăm ghi lại số tiền của hai hũ Jackpot sau mỗi kỳ Power 6/55. Trang độc lập, không bán vé và không chọn số giúp ai.',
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
        'power655' => array(
            'page' => 'ket-qua-power-6-55',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'power655',
            ),
        ),
        'vl-stats' => array(
            'page' => 'thong-ke-power-6-55',
            'view' => 'vl-stats',
            'args' => array(
                'game' => 'power655',
            ),
        ),
        'vl-check' => array(
            'page' => 'do-so-power-6-55',
            'view' => 'vl-check',
            'args' => array(
                'game' => 'power655',
            ),
        ),
        'lot-schedule' => array(
            'page' => 'gio-quay',
        ),
        'vl-list' => array(
            'page' => 'vietlott-hom-nay',
        ),
        'mega645' => array(
            'page' => 'ket-qua-mega-6-45',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'mega645',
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
    'content' => '7aedf8115a28',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
