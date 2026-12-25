<?php
defined('ABSPATH') || exit;

const S168_STORE = '116-lich-quay-xo-so';
const S168_SITE = array(
    'brand' => 'Giờ Mở Thưởng',
    'color' => '#123499',
    'title' => 'Giờ Mở Thưởng – Lịch quay theo ngày và đài',
    'desc' => 'Xem lịch tuần, tìm đài cùng giờ và phân biệt các kỳ của một sản phẩm trong ngày.',
    'about' => 'Giờ Mở Thưởng xếp giờ quay của các đài kiến thiết và Vietlott vào một bảng tuần. Lịch dựa trên các kỳ đã quay trong 14 ngày gần nhất.',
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
            'lottery/vietlott/bingo18.json',
            'lottery/vietlott/keno.json',
            'lottery/vietlott/lotto535.json',
            'lottery/vietlott/max3d.json',
            'lottery/vietlott/max3dpro.json',
            'lottery/vietlott/mega645.json',
            'lottery/vietlott/power655.json',
        ),
    ),
    'views' => array(
        'lot-schedule' => array(
            'page' => 'lich-quay',
        ),
        'lot-day' => array(
            'page' => 'ket-qua-ba-mien',
        ),
        'lot-province' => array(
            'page' => 'xo-so-theo-tinh',
        ),
        'vl-list' => array(
            'page' => 'cac-loai-ve',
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
    'content' => '84cc8859bfec',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
