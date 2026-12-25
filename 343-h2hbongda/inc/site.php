<?php
defined('ABSPATH') || exit;

const S282_STORE = '343-h2hbongda';
const S282_SITE = array(
    'brand' => 'H2HBongDa',
    'color' => '#1b5e4a',
    'title' => 'H2H | Đối đầu bóng đá qua từng lần gặp',
    'desc' => 'Đọc bốn lần Aston Villa gặp Leeds năm 2022 từ trận sáu bàn tới trận hòa không bàn thắng.',
    'about' => 'H2HBongDa nối hai đội sắp gặp nhau bằng các trận cũ giữa họ. Tỷ số cũ, lịch và phong độ đọc từ api.383.im.',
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
        'modules/names',
        'modules/price',
        'modules/football',
        'modules/odds',
        'modules/match-page',
        'modules/team',
        'modules/video',
        'modules/stories',
        'modules/views-common',
        'modules/views-football',
        'modules/views-odds',
        'modules/look',
        'modules/news',
    ),
    'feeds' => array(
        'football',
        'market',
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
            'football/hot.json',
            'football/leagues.json',
            'football/odds/{0}.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'h2h' => array(
            'page' => 'doi-dau',
            'view' => 'h2h',
        ),
        'form' => array(
            'page' => 'phong-do',
            'view' => 'form',
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'live',
            ),
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
            'view' => 'team',
        ),
        'league' => array(
            'page' => 'giai-dau',
            'view' => 'league',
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
    'content' => 'f07f91cb44d3',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
