<?php
defined('ABSPATH') || exit;

const S274_STORE = '268-mancityvn';
const S274_SITE = array(
    'brand' => 'ManCityVN',
    'color' => '#6cabdd',
    'title' => 'Manchester City: lịch, kết quả và thứ hạng Man City',
    'desc' => 'Theo Man City như đi dọc một dòng kênh: lịch thi đấu giờ Việt Nam, tỷ số từng trận, thứ hạng, đội hình và người ghi bàn. Trang do người hâm mộ làm.',
    'about' => 'ManCityVN vẽ mùa giải của Manchester City thành một dòng kênh. Mỗi cây cầu bắc qua kênh là một đối thủ đã gặp.',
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
        39,
        2,
        45,
        48,
    ),
    'club' => array(
        'id' => 50,
        'name' => 'Manchester City',
        'leagues' => array(
            39,
            2,
            45,
            48,
        ),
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
                'league' => 39,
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
    'content' => '0b99f629c9dd',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
