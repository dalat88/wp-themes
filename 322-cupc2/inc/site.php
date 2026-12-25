<?php
defined('ABSPATH') || exit;

const S263_STORE = '322-cupc2';
const S263_SITE = array(
    'brand' => 'CupC2',
    'color' => '#14110f',
    'title' => 'Cúp C2 Europa League: lịch, kết quả, bảng xếp hạng',
    'desc' => 'Lịch cúp C2 theo giờ Việt Nam, kết quả lượt vừa đá và bảng phân hạng 36 đội cháy sáng theo điểm. Có danh sách ghi bàn và hai trận chung kết gần đây.',
    'about' => 'CupC2 thức cùng các đêm Europa League: lịch từng lượt, kết quả và bảng phân hạng ba mươi sáu đội.',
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
        3,
        848,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/odds/{0}.json',
            'football/standings/3.json',
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-thi-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 3,
            ),
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
            'args' => array(
                'league' => 3,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
            'args' => array(
                'league' => 3,
            ),
        ),
        'teams' => array(
            'page' => 'doi-bong',
            'view' => 'teams',
            'args' => array(
                'league' => 3,
            ),
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
            'args' => array(
                'league' => 3,
            ),
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
            'args' => array(
                'league' => 3,
            ),
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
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
    'content' => 'b0c56e9d2388',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
