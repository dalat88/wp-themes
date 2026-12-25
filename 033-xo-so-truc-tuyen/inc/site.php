<?php
defined('ABSPATH') || exit;

const S156_STORE = '033-xo-so-truc-tuyen';
const S156_SITE = array(
    'brand' => 'Cửa Sổ Số',
    'color' => '#2f6fed',
    'title' => 'Cửa Sổ Số | Bảng xổ số trực tuyến ba miền',
    'desc' => 'Xem kết quả theo cột đài, đặt bảng cạnh ô dò vé và tìm lại ngày quay trên Cửa Sổ Số.',
    'about' => 'Cửa Sổ Số là bàn làm việc để theo dõi xổ số trên máy tính và điện thoại, kèm các bài hướng dẫn kiểm tra kết quả trên mạng cho an toàn.',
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
            'page' => 'ket-qua-ba-mien',
        ),
        'lot-ticket' => array(
            'page' => 'do-ve',
        ),
        'lot-province' => array(
            'page' => 'xo-so-theo-tinh',
        ),
        'lot-stats' => array(
            'page' => 'thong-ke-xo-so',
        ),
        'vl-list' => array(
            'page' => 'cac-loai-ve',
        ),
        'lot-schedule' => array(
            'page' => 'lich-quay',
        ),
        'mien-nam' => array(
            'page' => 'xo-so-mien-nam',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mn',
            ),
        ),
        'mien-trung' => array(
            'page' => 'xo-so-mien-trung',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mt',
            ),
        ),
        'mien-bac' => array(
            'page' => 'xo-so-mien-bac',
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
    'content' => 'ad51ca1c8071',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
