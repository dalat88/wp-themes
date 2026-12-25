<?php
defined('ABSPATH') || exit;

const S210_STORE = '326-matchcenter';
const S210_SITE = array(
    'brand' => 'MatchCenter',
    'color' => '#10162f',
    'title' => 'Thông tin trận đấu: tỷ số, số liệu, đội hình | MatchCenter',
    'desc' => 'Thông tin trận đấu trên một màn hình lớn: tỷ số trận đấu, vạch thời gian bàn thắng và thẻ, số liệu so sánh hai đội. Đổi trận bằng dải màn hình nhỏ.',
    'about' => 'MatchCenter dành gần hết màn hình cho một trận: tỷ số, vạch thời gian và số liệu hai đội. Các trận còn lại chờ ở dải bên phải. Dữ liệu trận đấu từ api.383.im.',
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
            'football/odds/{0}.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'centre' => array(
            'page' => 'truc-tiep-bong-da',
            'view' => 'centre',
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
        ),
        'lineups' => array(
            'page' => 'doi-hinh',
            'view' => 'lineups',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
            'view' => 'h2h',
        ),
        'best' => array(
            'page' => 'cau-thu-hay-nhat',
            'view' => 'best',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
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
    'content' => 'c3a6adf0e6d6',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
