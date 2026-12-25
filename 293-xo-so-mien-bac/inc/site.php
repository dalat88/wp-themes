<?php
defined('ABSPATH') || exit;

const S153_STORE = '293-xo-so-mien-bac';
const S153_SITE = array(
    'brand' => 'Số Thủ Đô',
    'color' => '#8c2f1b',
    'title' => 'Số Thủ Đô: kết quả xổ số miền Bắc hằng ngày',
    'desc' => 'Kết quả xổ số miền Bắc quay lúc 18:15 mỗi ngày, trình bày như câu đối dọc: giải đặc biệt trên hoành phi, 26 số còn lại treo theo từng giải.',
    'about' => 'Số Thủ Đô theo dõi xổ số miền Bắc mỗi tối và giữ lại các kỳ cũ để bạn đối chiếu khi cần.',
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
        'mien-bac' => array(
            'page' => 'xo-so-mien-bac',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mb',
            ),
        ),
        'lot-stats' => array(
            'page' => 'thong-ke-xo-so',
            'args' => array(
                'region' => 'mb',
            ),
        ),
        'lot-ticket' => array(
            'page' => 'do-ve',
        ),
        'lot-province' => array(
            'page' => 'xo-so-theo-tinh',
        ),
        'lot-schedule' => array(
            'page' => 'lich-quay',
        ),
        'lot-day' => array(
            'page' => 'ket-qua-ba-mien',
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
        'lien-he' => array(
            'view' => 'contact',
            'page' => 'lien-he',
        ),
        'nguon-du-lieu' => array(
            'view' => 'source',
            'page' => 'nguon-du-lieu',
        ),
    ),
    'content' => '6e8aae35a844',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
