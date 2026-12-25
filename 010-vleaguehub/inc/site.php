<?php
defined('ABSPATH') || exit;

const S270_STORE = '010-vleaguehub';
const S270_SITE = array(
    'brand' => 'VLeagueHub',
    'color' => '#b71c1c',
    'title' => 'V-League theo vòng và câu lạc bộ | VLeagueHub',
    'desc' => 'Tìm đội trên dãy phố VLeagueHub, xem lịch từng vòng, bảng điểm và số liệu các trận đã kết thúc ở V-League.',
    'about' => 'VLeagueHub ngồi ở đầu phố xem bóng đá Việt Nam: nhà ai lên tầng, nhà ai đóng cửa sớm đều ghi lại.',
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
        'modules/media',
        'modules/people',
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
        340,
        39,
        2,
        140,
        135,
        78,
        61,
        3,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/odds/{0}.json',
            'football/standings/340.json',
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-thi-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 340,
            ),
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
            'args' => array(
                'league' => 340,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
            'args' => array(
                'league' => 340,
            ),
        ),
        'teams' => array(
            'page' => 'doi-bong',
            'view' => 'teams',
            'args' => array(
                'league' => 340,
            ),
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
            'args' => array(
                'league' => 340,
            ),
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
            'args' => array(
                'league' => 340,
            ),
        ),
        'odds' => array(
            'page' => 'ty-le-keo',
            'view' => 'odds',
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
    'content' => 'e15dcaf3039f',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
