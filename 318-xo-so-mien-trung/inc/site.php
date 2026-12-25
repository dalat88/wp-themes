<?php
defined('ABSPATH') || exit;

const S155_STORE = '318-xo-so-mien-trung';
const S155_SITE = array(
    'brand' => 'Số Dải Cát',
    'color' => '#fdf3e1',
    'title' => 'Số Dải Cát: kết quả xổ số miền Trung hôm nay',
    'desc' => 'Xổ số miền Trung quay 17:15. Mỗi đài một dải kết quả đủ 18 số, kèm bản đồ các đài từ Quảng Bình vào Ninh Thuận và lên Tây Nguyên theo thứ quay.',
    'about' => 'Số Dải Cát đi dọc miền Trung và Tây Nguyên, ghi lại kết quả từng đài theo đúng ngày mở thưởng.',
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
            'lottery/live.json',
            'lottery/region/mb.json',
            'lottery/region/mn.json',
            'lottery/region/mt.json',
        ),
    ),
    'views' => array(
        'mien-trung' => array(
            'page' => 'ket-qua-mien-trung',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mt',
            ),
        ),
        'lot-stats' => array(
            'page' => 'bang-tan-suat',
            'args' => array(
                'region' => 'mt',
            ),
        ),
        'lot-ticket' => array(
            'page' => 'kiem-tra-ve',
        ),
        'lot-province' => array(
            'page' => 'dai-xo-so',
        ),
        'lot-schedule' => array(
            'page' => 'gio-quay',
        ),
        'lot-day' => array(
            'page' => 'xo-so-hom-nay',
        ),
        'mien-nam' => array(
            'page' => 'ket-qua-mien-nam',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mn',
            ),
        ),
        'mien-bac' => array(
            'page' => 'ket-qua-mien-bac',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mb',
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
    'content' => 'd564999c5bcb',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
