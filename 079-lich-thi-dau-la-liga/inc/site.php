<?php
defined('ABSPATH') || exit;

const S117_STORE = '079-lich-thi-dau-la-liga';
const S117_SITE = array(
    'brand' => 'Nắng La Liga',
    'color' => '#1f5fa8',
    'title' => 'Lịch La Liga theo giờ Việt Nam | Nắng La Liga',
    'desc' => 'Tìm giờ xem bóng đá Tây Ban Nha, đối chiếu ngày tại sân và tra lịch theo từng vòng.',
    'about' => 'Nắng La Liga ghép mỗi trận thành một viên gạch men. Màu gạch cho biết ở Tây Ban Nha lúc đó còn nắng hay đã lên đèn, giờ chính giữa là giờ Việt Nam.',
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
        140,
        143,
        2,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/140.json',
        ),
        'leagues' => array(
            140,
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-tung-vong',
            'view' => 'rounds',
            'args' => array(
                'league' => 140,
            ),
        ),
        'league' => array(
            'page' => 'toan-canh-mua',
            'view' => 'league',
            'args' => array(
                'league' => 140,
            ),
        ),
        'standings' => array(
            'page' => 'bxh',
            'args' => array(
                'league' => 140,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'args' => array(
                'league' => 140,
            ),
        ),
        'stats' => array(
            'page' => 'thong-ke',
            'args' => array(
                'league' => 140,
            ),
        ),
        'form' => array(
            'page' => 'phong-do-doi',
            'args' => array(
                'league' => 140,
            ),
        ),
        'team' => array(
            'page' => 'doi-bong',
        ),
        'match' => array(
            'page' => 'tran-dau',
        ),
        'video' => array(
            'page' => 'video',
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
    'content' => 'e2158eba609d',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
