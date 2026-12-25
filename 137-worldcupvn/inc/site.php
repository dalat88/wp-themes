<?php
defined('ABSPATH') || exit;

const S268_STORE = '137-worldcupvn';
const S268_SITE = array(
    'brand' => 'WorldCupVN',
    'color' => '#b1002c',
    'title' => 'World Cup theo năm và vòng đấu | WorldCupVN',
    'desc' => 'Tìm lại một trận chung kết qua tên hai đội rồi lần theo hành trình từ vòng bảng tới trận cuối.',
    'about' => 'WorldCupVN giữ lại mọi kỳ World Cup trên một bức tường, để bốn năm chờ đợi có cái mà xem.',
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
        1,
        34,
        30,
        5,
    ),
    'pool' => array(
        'leagues' => array(
            1,
            30,
            31,
            32,
            34,
            29,
            33,
            37,
            10,
        ),
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/1.json',
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-world-cup',
            'view' => 'rounds',
            'args' => array(
                'league' => 1,
            ),
        ),
        'standings' => array(
            'page' => 'bang-dau-world-cup',
            'view' => 'standings',
            'args' => array(
                'league' => 1,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
            'args' => array(
                'league' => 1,
            ),
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
            'args' => array(
                'league' => 1,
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
    'content' => '03978d68a430',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
