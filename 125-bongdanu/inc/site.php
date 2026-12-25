<?php
defined('ABSPATH') || exit;

const S297_STORE = '125-bongdanu';
const S297_SITE = array(
    'brand' => 'BongDaNu',
    'color' => '#7b1e52',
    'title' => 'Bóng đá nữ theo giờ Việt Nam | BongDaNu',
    'desc' => 'Tìm trận nữ theo tên đội, xem giờ bóng lăn ở Việt Nam và đối chiếu kết quả với bảng điểm của từng giải.',
    'about' => 'BongDaNu theo lịch, kết quả và bảng xếp hạng các giải nữ, cùng các trận của tuyển nữ Việt Nam.',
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
        'modules/media',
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
        44,
        254,
        525,
        146,
    ),
    'pool' => array(
        'match' => '\\bwomen\\b|\\bfemen|frauen|\\bwsl\\b|femin|\\bnữ\\b',
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/44.json',
        ),
    ),
    'views' => array(
        'pool-next' => array(
            'page' => 'lich-thi-dau',
            'view' => 'pool-next',
        ),
        'pool-done' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'pool-done',
        ),
        'pool-tables' => array(
            'page' => 'bang-xep-hang',
            'view' => 'pool-tables',
            'args' => array(
                'leagues' => array(
                    44,
                    254,
                    525,
                    146,
                    897,
                    1189,
                    8,
                    91,
                ),
            ),
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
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
    'content' => 'bd279d769dd4',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
