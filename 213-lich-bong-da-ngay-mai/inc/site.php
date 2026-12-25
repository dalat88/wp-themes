<?php
defined('ABSPATH') || exit;

const S113_STORE = '213-lich-bong-da-ngay-mai';
const S113_SITE = array(
    'brand' => 'Sân Ngày Mai',
    'color' => '#23245c',
    'title' => 'Lịch bóng đá ngày mai theo giờ Việt Nam | Sân Ngày Mai',
    'desc' => 'Tìm trận đầu ngày, xem các cặp đá khuya và kiểm thay đổi trước khi hẹn bạn bè.',
    'about' => 'Sân Ngày Mai dành cho người xem lịch từ tối hôm trước. Trận 1 giờ sáng và trận 8 giờ tối nằm ở hai khoảng trời khác nhau nên khó nhầm ngày.',
    'load' => array(
        'helpers',
        'api',
        'setup',
        'assets',
        'cache',
        'routes',
        'seo',
        'modules/states',
        'modules/events',
        'modules/kit',
        'modules/posts',
        'modules/contact',
        'modules/football',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
    ),
    'feeds' => array(
        'football',
    ),
    'probe' => 'football/hot.json',
    'top_leagues' => array(
        39,
        2,
        140,
        135,
        78,
        61,
        3,
        340,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{1}.json',
            'football/hot.json',
        ),
    ),
    'views' => array(
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'live' => array(
            'page' => 'ty-so-dang-chay',
        ),
        'results' => array(
            'page' => 'da-ket-thuc',
        ),
        'standings' => array(
            'page' => 'bxh',
        ),
        'leagues' => array(
            'page' => 'danh-sach-giai',
        ),
        'league' => array(
            'page' => 'trang-giai',
        ),
        'match' => array(
            'page' => 'chi-tiet-tran',
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
        ),
        'h2h' => array(
            'page' => 'lich-su-doi-dau',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
        ),
        'tomorrow' => array(
            'page' => 'lich-ngay-mai',
            'view' => 'fixtures',
            'args' => array(
                'offset' => 1,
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
    'content' => '7b8d494f03da',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
