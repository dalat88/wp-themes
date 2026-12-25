<?php
defined('ABSPATH') || exit;

const S288_STORE = '048-footballrecords';
const S288_SITE = array(
    'brand' => 'FootballRecords',
    'color' => '#222222',
    'title' => 'FootballRecords | Kỷ lục bóng đá theo giải và mùa',
    'desc' => 'Tra thành tích của năm giải vô địch châu Âu từ mùa 2010/11 và tìm những đội cùng chạm một mốc điểm.',
    'about' => 'FootballRecords gom những con số lớn nhất và nhỏ nhất của bóng đá, đặt từng số vào tủ kính kèm nhãn ghi đội và mùa.',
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
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
        ),
        'champions' => array(
            'page' => 'lich-su-vo-dich',
            'view' => 'champions',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
        ),
        'best' => array(
            'page' => 'cau-thu-hay-nhat',
            'view' => 'best',
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'stats',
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
    'content' => '42dcd1af41d0',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
