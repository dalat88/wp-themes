<?php
defined('ABSPATH') || exit;

const S164_STORE = '150-max-3d';
const S164_SITE = array(
    'brand' => 'Ba Chữ Số',
    'color' => '#1b1b1e',
    'title' => 'Max 3D theo từng bộ số | Ba Chữ Số',
    'desc' => 'Chọn bộ trên hàng giải, nhìn ba trục dừng và đối chiếu với ngày quay cùng mã kỳ.',
    'about' => 'Ba Chữ Số dùng hình máy quay số để đọc kết quả Max 3D. Máy chỉ chạy lại những bộ đã mở thưởng, không tự sinh số và không nhận tiền.',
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
        'max3d' => array(
            'page' => 'ket-qua-max-3d',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'max3d',
            ),
        ),
        'vl-stats' => array(
            'page' => 'thong-ke-max-3d',
            'view' => 'vl-stats',
            'args' => array(
                'game' => 'max3d',
            ),
        ),
        'vl-check' => array(
            'page' => 'do-so-max-3d',
            'view' => 'vl-check',
            'args' => array(
                'game' => 'max3d',
            ),
        ),
        'lot-schedule' => array(
            'page' => 'gio-quay',
        ),
        'vl-list' => array(
            'page' => 'vietlott-hom-nay',
        ),
        'max3dpro' => array(
            'page' => 'ket-qua-max-3d-pro',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'max3dpro',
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
    'content' => '3dbe2c73d0a2',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
