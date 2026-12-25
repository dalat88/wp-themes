<?php
defined('ABSPATH') || exit;

const S110_STORE = '247-ket-qua-bong-da-moi-nhat';
const S110_SITE = array(
    'brand' => 'Còi Mãn Cuộc',
    'color' => '#00a36c',
    'title' => 'Còi Mãn Cuộc | Kết quả bóng đá mới nhất theo sân',
    'desc' => 'Đọc trận vừa xong, xem số bàn trong ngày và kiểm tra điểm sau tiếng còi cuối.',
    'about' => 'Còi Mãn Cuộc lấy trận vừa kết thúc làm trang bìa, các trận còn lại xếp thành danh bạ chữ.',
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
        'modules/video',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
    ),
    'feeds' => array(
        'football',
        'video',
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
            'football/fixtures/{0}.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
            'football/video/live.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'ty-so-truc-tuyen',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
        ),
        'results' => array(
            'page' => 'da-ket-thuc',
        ),
        'standings' => array(
            'page' => 'thu-hang',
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
        'scorers' => array(
            'page' => 'chan-sut',
        ),
        'stats' => array(
            'page' => 'con-so',
        ),
        'video' => array(
            'page' => 'video-bong-da',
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
    'content' => '88be967e9b5e',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
