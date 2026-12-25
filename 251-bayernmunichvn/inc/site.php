<?php
defined('ABSPATH') || exit;

const S278_STORE = '251-bayernmunichvn';
const S278_SITE = array(
    'brand' => 'BayernMunichVN',
    'color' => '#dc052d',
    'title' => 'Bayern Munich: lịch thi đấu, kết quả và thứ hạng',
    'desc' => 'Lịch thi đấu Bayern Munich giờ Việt Nam, tỷ số tám trận vừa đá, thứ hạng Bundesliga, đội hình ra sân và chân sút, do cổ động viên Bayern ghi.',
    'about' => 'BayernMunichVN là quán nhỏ kể chuyện Bayern Munich: mỗi trận một bàn dài, mỗi bàn thắng một cốc đầy.',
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
        'modules/club',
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
        78,
        2,
        81,
        529,
    ),
    'club' => array(
        'id' => 157,
        'name' => 'Bayern Munich',
        'leagues' => array(
            78,
            2,
            81,
            529,
        ),
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/78.json',
        ),
    ),
    'views' => array(
        'club-next' => array(
            'page' => 'lich-thi-dau',
            'view' => 'club-next',
        ),
        'club-done' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'club-done',
        ),
        'club-table' => array(
            'page' => 'bang-xep-hang',
            'view' => 'club-table',
        ),
        'club-squad' => array(
            'page' => 'doi-hinh',
            'view' => 'club-squad',
        ),
        'club-stats' => array(
            'page' => 'thong-ke',
            'view' => 'club-stats',
        ),
        'club-clips' => array(
            'page' => 'video-bong-da',
            'view' => 'club-clips',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
            'args' => array(
                'league' => 78,
            ),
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
    'content' => 'aa5b177d0839',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
