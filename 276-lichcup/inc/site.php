<?php
defined('ABSPATH') || exit;

const S215_STORE = '276-lichcup';
const S215_SITE = array(
    'brand' => 'LichCup',
    'color' => '#0c1f3f',
    'title' => 'Lịch thi đấu cúp C1, C2, C3 và nhánh đấu | LichCup',
    'desc' => 'Lịch thi đấu cúp C1 theo từng lượt, giờ Việt Nam, kèm nhánh đấu ghép theo thứ hạng hiện tại. Có lịch Europa League và Conference League.',
    'about' => 'LichCup theo ba cúp châu Âu: Champions League, Europa League và Conference League, từ vòng phân hạng tới trận chung kết.',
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
        3,
        848,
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
            'page' => 'lich-cup-c1',
            'view' => 'rounds',
            'args' => array(
                'league' => 2,
            ),
        ),
        'rounds-c2' => array(
            'page' => 'lich-cup-c2',
            'view' => 'rounds',
            'args' => array(
                'league' => 3,
            ),
        ),
        'rounds-c3' => array(
            'page' => 'lich-cup-c3',
            'view' => 'rounds',
            'args' => array(
                'league' => 848,
            ),
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
        ),
        'odds' => array(
            'page' => 'ty-le-keo',
            'view' => 'odds',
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
    'content' => 'b3b3e2cf6e40',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
