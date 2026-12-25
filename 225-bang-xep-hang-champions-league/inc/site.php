<?php
defined('ABSPATH') || exit;

const S123_STORE = '225-bang-xep-hang-champions-league';
const S123_SITE = array(
    'brand' => 'Bảng Phân Hạng',
    'color' => '#07111f',
    'title' => 'Bảng xếp hạng Champions League theo ba vành | Bảng Phân Hạng',
    'desc' => 'So vị trí thứ tám với thứ chín và xem đội nào đang giữ suất play-off cuối cùng trên bảng chung Cúp C1.',
    'about' => 'Bảng Phân Hạng theo vòng phân hạng Champions League và xếp từng đội vào quỹ đạo của mình: vào thẳng, đá play-off hoặc ra về.',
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
        2,
        3,
        848,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/2.json',
            'football/standings/3.json',
            'football/standings/848.json',
        ),
        'leagues' => array(
            2,
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-tung-vong',
            'view' => 'rounds',
            'args' => array(
                'league' => 2,
            ),
        ),
        'league' => array(
            'page' => 'toan-canh-mua',
            'view' => 'league',
            'args' => array(
                'league' => 2,
            ),
        ),
        'standings' => array(
            'page' => 'bang-diem',
            'args' => array(
                'league' => 2,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'args' => array(
                'league' => 2,
            ),
        ),
        'stats' => array(
            'page' => 'thong-ke',
            'args' => array(
                'league' => 2,
            ),
        ),
        'form' => array(
            'page' => 'phong-do-doi',
            'args' => array(
                'league' => 2,
            ),
        ),
        'team' => array(
            'page' => 'doi-bong',
        ),
        'match' => array(
            'page' => 'tran-dau',
        ),
        'live' => array(
            'page' => 'ty-so-dang-chay',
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
    'content' => '92149347fcc9',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
