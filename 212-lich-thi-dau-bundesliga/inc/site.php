<?php
defined('ABSPATH') || exit;

const S119_STORE = '212-lich-thi-dau-bundesliga';
const S119_SITE = array(
    'brand' => 'Khán Đài Vàng',
    'color' => '#111111',
    'title' => 'Lịch Bundesliga theo vòng và giờ Việt Nam | Khán Đài Vàng',
    'desc' => 'Xem lịch 34 vòng, nhận ra đội chủ nhà qua biểu tượng và tìm những trận đá sau nửa đêm ở Việt Nam.',
    'about' => 'Khán Đài Vàng xếp lịch Bundesliga lên một lưới hình khối. Tròn là chủ nhà, vuông là khách, số in đậm là giờ Việt Nam.',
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
        78,
        2,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            78,
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'vong-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 78,
            ),
        ),
        'league' => array(
            'page' => 'toan-canh-mua',
            'view' => 'league',
            'args' => array(
                'league' => 78,
            ),
        ),
        'standings' => array(
            'page' => 'bang-diem',
            'args' => array(
                'league' => 78,
            ),
        ),
        'scorers' => array(
            'page' => 'chan-sut',
            'args' => array(
                'league' => 78,
            ),
        ),
        'stats' => array(
            'page' => 'con-so',
            'args' => array(
                'league' => 78,
            ),
        ),
        'form' => array(
            'page' => 'phong-do-doi',
            'args' => array(
                'league' => 78,
            ),
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
        ),
        'match' => array(
            'page' => 'chi-tiet-tran',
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
    'content' => 'da43d98708c0',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
