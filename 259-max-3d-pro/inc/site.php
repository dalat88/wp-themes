<?php
defined('ABSPATH') || exit;

const S165_STORE = '259-max-3d-pro';
const S165_SITE = array(
    'brand' => 'Cặp Ba Số',
    'color' => '#f6f6fb',
    'title' => 'Max 3D Pro: kết quả theo cặp hai bộ ba chữ số',
    'desc' => 'Max 3D Pro kỳ mới nhất, viết theo từng cặp hai bộ ba chữ số như trên vé. Có giải Đặc biệt, Nhất, Nhì, Ba, số người trúng và các cặp Đặc biệt của 40 kỳ.',
    'about' => 'Cặp Ba Số viết kết quả Max 3D Pro thành từng đôi, vì vé Pro luôn gồm hai bộ số. Chúng tôi không bán vé, không gợi ý cặp nào nên mua.',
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
        'max3dpro' => array(
            'page' => 'ket-qua-max-3d-pro',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'max3dpro',
            ),
        ),
        'vl-stats' => array(
            'page' => 'thong-ke-max-3d-pro',
            'view' => 'vl-stats',
            'args' => array(
                'game' => 'max3dpro',
            ),
        ),
        'vl-check' => array(
            'page' => 'do-so-max-3d-pro',
            'view' => 'vl-check',
            'args' => array(
                'game' => 'max3dpro',
            ),
        ),
        'lot-schedule' => array(
            'page' => 'lich-quay',
        ),
        'vl-list' => array(
            'page' => 'cac-loai-ve',
        ),
        'max3d' => array(
            'page' => 'ket-qua-max-3d',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'max3d',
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
    'content' => 'e62c1be626b2',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
