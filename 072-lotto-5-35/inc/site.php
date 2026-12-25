<?php
defined('ABSPATH') || exit;

const S163_STORE = '072-lotto-5-35';
const S163_SITE = array(
    'brand' => 'Năm Ba Lăm',
    'color' => '#fff7db',
    'title' => 'Lotto 5/35 kỳ trưa và kỳ tối | Năm Ba Lăm',
    'desc' => 'Tra hai kỳ Lotto 5/35 cùng ngày, phân biệt năm số chính với số đặc biệt và mở bảng chi tiết theo mã kỳ.',
    'about' => 'Năm Ba Lăm xếp kỳ trưa và kỳ tối của Lotto 5/35 cạnh nhau để dễ so. Đây là trang đọc kết quả độc lập, không bán vé, không đoán số.',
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
        'lotto535' => array(
            'page' => 'ket-qua-lotto-5-35',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'lotto535',
            ),
        ),
        'vl-stats' => array(
            'page' => 'thong-ke-lotto-5-35',
            'view' => 'vl-stats',
            'args' => array(
                'game' => 'lotto535',
            ),
        ),
        'vl-check' => array(
            'page' => 'do-so-lotto-5-35',
            'view' => 'vl-check',
            'args' => array(
                'game' => 'lotto535',
            ),
        ),
        'lot-schedule' => array(
            'page' => 'lich-mo-thuong',
        ),
        'vl-list' => array(
            'page' => 'ket-qua-vietlott',
        ),
        'power655' => array(
            'page' => 'ket-qua-power-6-55',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'power655',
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
    'content' => '7cb37a878326',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
