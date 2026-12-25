<?php
defined('ABSPATH') || exit;

const S129_STORE = '181-vua-pha-luoi';
const S129_SITE = array(
    'brand' => 'Giày Vàng',
    'color' => '#12100a',
    'title' => 'Giày Vàng | Vua phá lưới và số trận đã ghi nhận',
    'desc' => 'Tra chân sút theo giải, xem số bàn, kiến tạo và kiểm tra khoảng dữ liệu trước khi so các cầu thủ.',
    'about' => 'Giày Vàng dựng sân khấu cho những người ghi bàn. Bục cao hay thấp đúng theo số bàn nguồn đã chốt.',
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
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/3.json',
            'football/standings/340.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            2,
            3,
            39,
            61,
            78,
            135,
            140,
            340,
        ),
    ),
    'views' => array(
        'scorers' => array(
            'page' => 'vua-pha-luoi',
        ),
        'standings' => array(
            'page' => 'bxh',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'stats' => array(
            'page' => 'thong-ke',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'leagues' => array(
            'page' => 'giai-dau',
        ),
        'league' => array(
            'page' => 'giai',
        ),
        'match' => array(
            'page' => 'tran-dau',
        ),
        'team' => array(
            'page' => 'doi-bong',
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
    'content' => '470bb5bb53dc',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
