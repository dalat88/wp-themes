<?php
defined('ABSPATH') || exit;

const S269_STORE = '084-eurofootball';
const S269_SITE = array(
    'brand' => 'EuroFootball',
    'color' => '#0b3d91',
    'title' => 'Euro 2024 qua từng vòng đấu | EuroFootball',
    'desc' => 'Lần theo bảy trận của Tây Ban Nha, mở từng bảng và tra các kỷ lục của vòng chung kết Euro 2024.',
    'about' => 'EuroFootball nối các kỳ Euro lại với nhau, và lấp khoảng giữa bằng những giải đội tuyển đang đá.',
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
        'modules/football',
        'modules/match-page',
        'modules/team',
        'modules/pool',
        'modules/video',
        'modules/stories',
        'modules/people',
        'modules/knowledge',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
        'modules/news',
    ),
    'feeds' => array(
        'football',
        'video',
    ),
    'probe' => 'football/hot.json',
    'top_leagues' => array(
        4,
        5,
        32,
    ),
    'pool' => array(
        'leagues' => array(
            4,
            960,
            5,
            32,
        ),
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/4.json',
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-euro',
            'view' => 'rounds',
            'args' => array(
                'league' => 4,
            ),
        ),
        'standings' => array(
            'page' => 'bang-dau-euro',
            'view' => 'standings',
            'args' => array(
                'league' => 4,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
            'args' => array(
                'league' => 4,
            ),
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
            'args' => array(
                'league' => 4,
            ),
        ),
        'champions' => array(
            'page' => 'lich-su-vo-dich',
            'view' => 'champions',
        ),
        'pool-next' => array(
            'page' => 'lich-thi-dau',
            'view' => 'pool-next',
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
    'content' => 'a3229c48d9fb',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
