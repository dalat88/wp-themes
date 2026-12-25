<?php
defined('ABSPATH') || exit;

const S241_STORE = '228-bongdatructiep';
const S241_SITE = array(
    'brand' => 'BongDaTrucTiep',
    'color' => '#0e1013',
    'title' => 'Trực tiếp bóng đá trên từng ô trận | BongDaTrucTiep',
    'desc' => 'Theo dõi nhiều sân cùng lúc, tìm trận đang đá qua viền đỏ và xem lại tỷ số khi trận rời màn hình.',
    'about' => 'BongDaTrucTiep dựng một tường ô như trong xe truyền hình: mỗi ô một trận, ô viền đỏ là trận đang đá.',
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
        'live' => array(
            'page' => 'livescore',
            'view' => 'live',
        ),
        'odds-live' => array(
            'page' => 'keo-live',
            'view' => 'odds-live',
        ),
        'air' => array(
            'page' => 'lich-phat-song',
            'view' => 'air',
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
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
    'content' => '3df42e73a16e',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
