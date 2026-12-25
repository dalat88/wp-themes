<?php
defined('ABSPATH') || exit;

const S134_STORE = '062-phan-tich-tran-dau';
const S134_SITE = array(
    'brand' => 'Kính Lúp Trận',
    'color' => '#0f3d91',
    'title' => 'Kính Lúp Trận và phong độ hai đội trước giờ đá',
    'desc' => 'Đọc chuỗi năm trận từ đúng đầu, so thứ hạng cả mùa và tra lần gặp gần nhất trên cùng sân.',
    'about' => 'Kính Lúp Trận đặt một cặp đấu dưới ống kính mỗi lần. Lớp ngoài là bảng điểm và phong độ, lớp trong là những lần hai đội từng gặp nhau.',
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
            'football/hot.json',
            'football/leagues.json',
            'football/standings/39.json',
        ),
        'leagues' => array(
            39,
        ),
    ),
    'views' => array(
        'results' => array(
            'page' => 'da-ket-thuc',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
        ),
        'lineups' => array(
            'page' => 'doi-hinh',
        ),
        'stats' => array(
            'page' => 'con-so',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
        ),
        'standings' => array(
            'page' => 'thu-hang',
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
        'lien-he' => array(
            'view' => 'contact',
            'page' => 'lien-he',
        ),
        'nguon-du-lieu' => array(
            'view' => 'source',
            'page' => 'nguon-du-lieu',
        ),
    ),
    'content' => '1c167cace1f8',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
