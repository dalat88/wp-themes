<?php
defined('ABSPATH') || exit;

const S157_STORE = '144-thong-ke-xo-so';
const S157_SITE = array(
    'brand' => 'Sổ Thống Kê',
    'color' => '#0e1a1f',
    'title' => 'Thống kê xổ số theo miền và kỳ quay | Sổ Thống Kê',
    'desc' => 'Đọc bảng hai số cuối theo hàng, cột và kiểm tra từng lượt theo ngày quay của từng đài.',
    'about' => 'Sổ Thống Kê đếm lại hai chữ số cuối của mọi giải đã quay và bày ra cho người thích đọc số liệu. Số trong sổ kể chuyện đã qua.',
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
            'page' => 'tan-suat',
        ),
        'lot-day' => array(
            'page' => 'ket-qua-theo-ngay',
        ),
        'lot-province' => array(
            'page' => 'cac-dai',
        ),
        'vl-stats' => array(
            'page' => 'tan-suat-vietlott',
        ),
        'mien-nam' => array(
            'page' => 'xsmn',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mn',
            ),
        ),
        'mien-trung' => array(
            'page' => 'xsmt',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mt',
            ),
        ),
        'mien-bac' => array(
            'page' => 'xsmb',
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
    'content' => '1f2507fff8f7',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
