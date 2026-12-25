<?php
defined('ABSPATH') || exit;

const S159_STORE = '165-soi-cau-xo-so';
const S159_SITE = array(
    'brand' => 'Soi Gương Số',
    'color' => '#3c096c',
    'title' => 'Soi Gương Số | Thử lại sáu cách soi cầu xổ số',
    'desc' => 'Tự đếm số kỳ có mặt của một cặp và xem các mẹo từng trùng bao nhiêu lần trong dữ liệu miền Bắc.',
    'about' => 'Soi Gương Số không cho số. Chúng tôi lấy các mẹo soi cầu đang lưu truyền, chạy thử trên kết quả đã quay và ghi lại mẹo nào hơn được chọn bừa.',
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
            'page' => 'thong-ke-xo-so',
        ),
        'lot-day' => array(
            'page' => 'ket-qua-ba-mien',
        ),
        'lot-province' => array(
            'page' => 'xo-so-theo-tinh',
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
    'content' => 'a7da1484c9bd',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
