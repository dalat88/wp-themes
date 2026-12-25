<?php
defined('ABSPATH') || exit;

const S158_STORE = '036-thong-ke-loto';
const S158_SITE = array(
    'brand' => 'Đầu Đuôi',
    'color' => '#4c956c',
    'title' => 'Đầu Đuôi | Thống kê loto và bảng hai số cuối',
    'desc' => 'Tìm một cặp ở hai phía của bảng, phân biệt kết quả của một kỳ với tổng theo đầu và đuôi trong 30 kỳ miền Bắc.',
    'about' => 'Đầu Đuôi tách mỗi cặp loto thành hai chữ số rồi xếp sang hai bên một trục, để nhìn một lần là thấy chữ số nào về dày, chữ số nào thưa.',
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
        'lot-stats' => array(
            'page' => 'bang-tan-suat',
        ),
        'lot-day' => array(
            'page' => 'xo-so-hom-nay',
        ),
        'lot-province' => array(
            'page' => 'dai-xo-so',
        ),
        'lot-ticket' => array(
            'page' => 'kiem-tra-ve',
        ),
        'mien-nam' => array(
            'page' => 'ket-qua-mien-nam',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mn',
            ),
        ),
        'mien-trung' => array(
            'page' => 'ket-qua-mien-trung',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mt',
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
    'content' => 'c2b048555a83',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
