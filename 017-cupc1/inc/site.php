<?php
defined('ABSPATH') || exit;

const S262_STORE = '017-cupc1';
const S262_SITE = array(
    'brand' => 'CupC1',
    'color' => '#0b1030',
    'title' => 'Cúp C1 châu Âu theo lượt đấu | CupC1',
    'desc' => 'Xem giờ bóng lăn tại Việt Nam, kết quả từng lượt và vị trí vòng phân hạng trên CupC1. Tra các trận chung kết từ năm 2000.',
    'about' => 'CupC1 dẫn bạn đi qua từng lượt trận của cúp C1 châu Âu, từ trận mở màn vòng phân hạng tới đêm chung kết.',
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
        'modules/knowledge',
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
        2,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/odds/{0}.json',
            'football/standings/2.json',
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-thi-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 2,
            ),
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
            'args' => array(
                'league' => 2,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
            'args' => array(
                'league' => 2,
            ),
        ),
        'teams' => array(
            'page' => 'doi-bong',
            'view' => 'teams',
            'args' => array(
                'league' => 2,
            ),
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
            'args' => array(
                'league' => 2,
            ),
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
            'args' => array(
                'league' => 2,
            ),
        ),
        'h2h' => array(
            'page' => 'doi-dau',
            'view' => 'h2h',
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
    'content' => 'd9df1ff4ef3b',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
