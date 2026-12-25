<?php
defined('ABSPATH') || exit;

const S154_STORE = '292-xo-so-mien-nam';
const S154_SITE = array(
    'brand' => 'Số Miệt Vườn',
    'color' => '#bfe9ef',
    'title' => 'Số Miệt Vườn: xổ số miền Nam, kết quả từng đài',
    'desc' => 'Xổ số miền Nam quay 16:15 mỗi ngày. Mỗi đài một chiếc ghe, tên đài treo trên cây bẹo, đủ 18 số từ giải tám tới giải đặc biệt, kèm ô dò vé.',
    'about' => 'Số Miệt Vườn gom kết quả các đài từ Đà Lạt, Đông Nam Bộ tới Cà Mau về một bến, ngày nào đài nào thì ghe đài đó ghé.',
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
        'mien-nam' => array(
            'page' => 'xsmn',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mn',
            ),
        ),
        'lot-stats' => array(
            'page' => 'tan-suat',
            'args' => array(
                'region' => 'mn',
            ),
        ),
        'lot-ticket' => array(
            'page' => 'tra-ve-so',
        ),
        'lot-province' => array(
            'page' => 'cac-dai',
        ),
        'lot-schedule' => array(
            'page' => 'lich-mo-thuong',
        ),
        'lot-day' => array(
            'page' => 'ket-qua-theo-ngay',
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
    'content' => '7c38bae6b696',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
