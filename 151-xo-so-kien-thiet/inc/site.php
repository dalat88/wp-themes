<?php
defined('ABSPATH') || exit;

const S151_STORE = '151-xo-so-kien-thiet';
const S151_SITE = array(
    'brand' => 'Vé Kiến Thiết',
    'color' => '#c9184a',
    'title' => 'Vé Kiến Thiết | Kết quả từng đài và tra vé ba miền',
    'desc' => 'Đọc khung đặc biệt, tìm các giải theo cột đài và dò tờ vé có ngày quay cũ.',
    'about' => 'Vé Kiến Thiết ghi lại kết quả từng đài như một tờ dò và giải thích những dòng chữ in trên tờ vé. Trang không bán vé, không nhận đổi thưởng.',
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
            'lottery/vietlott/lotto535.json',
            'lottery/vietlott/mega645.json',
            'lottery/vietlott/power655.json',
        ),
    ),
    'views' => array(
        'lot-day' => array(
            'page' => 'ket-qua-theo-ngay',
        ),
        'lot-province' => array(
            'page' => 'cac-dai',
        ),
        'lot-ticket' => array(
            'page' => 'tra-ve-so',
        ),
        'lot-stats' => array(
            'page' => 'tan-suat',
        ),
        'lot-schedule' => array(
            'page' => 'lich-mo-thuong',
        ),
        'vl-list' => array(
            'page' => 'ket-qua-vietlott',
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
    'content' => 'eac7ac675d00',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
