<?php
defined('ABSPATH') || exit;

const S108_STORE = '208-livescore-quoc-te';
const S108_SITE = array(
    'brand' => 'Vòng Múi Giờ',
    'color' => '#062c30',
    'title' => 'Livescore quốc tế theo giờ Việt Nam và giờ sân | Vòng Múi Giờ',
    'desc' => 'Tra giờ bóng lăn ở hai nơi, chọn trận trên bản đồ và xem tỷ số các giải quốc tế theo ngày ở Việt Nam.',
    'about' => 'Vòng Múi Giờ gom trận đấu theo châu lục và đặt giờ địa phương cạnh giờ Việt Nam.',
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
        1,
        5,
        4,
        9,
        7,
        6,
        2,
        3,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/standings/2.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'ty-so-dang-chay',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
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
        'scorers' => array(
            'page' => 'vua-pha-luoi',
        ),
        'stats' => array(
            'page' => 'thong-ke',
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
    'content' => '451f0ce20beb',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
