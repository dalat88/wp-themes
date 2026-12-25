<?php
defined('ABSPATH') || exit;

const S146_STORE = '325-bong-da-viet-nam';
const S146_SITE = array(
    'brand' => 'Cỏ Nội',
    'color' => '#a4161a',
    'title' => 'Bóng đá Việt Nam: V-League, đội tuyển | Cỏ Nội',
    'desc' => 'Bóng đá Việt Nam gom về một sân: vòng đấu V-League, thứ hạng, phong độ từng đội, chân sút, video trong nước và chuyện nghề từ lò trẻ tới khán đài.',
    'about' => 'Cỏ Nội theo V-League, hạng Nhất và các đội tuyển Việt Nam bằng số liệu theo vòng và bài giải thích dễ hiểu.',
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
        340,
        637,
        17,
        7,
        39,
        2,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/340.json',
            'football/standings/637.json',
            'football/video/live.json',
        ),
        'leagues' => array(
            340,
        ),
    ),
    'views' => array(
        'scorers' => array(
            'page' => 'chan-sut',
        ),
        'form' => array(
            'page' => 'phong-do',
        ),
        'video' => array(
            'page' => 'video-bong-da',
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
    'content' => 'bd5d990bd039',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
