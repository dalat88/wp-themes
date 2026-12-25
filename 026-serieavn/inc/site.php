<?php
defined('ABSPATH') || exit;

const S265_STORE = '026-serieavn';
const S265_SITE = array(
    'brand' => 'SerieAVN',
    'color' => '#12352a',
    'title' => 'Serie A theo từng vòng đấu | SerieAVN',
    'desc' => 'Xem lịch bóng đá Ý theo giờ Việt Nam, điểm các câu lạc bộ, tổng bàn vòng trước và tỷ lệ thắng sân nhà, sân khách trong mùa.',
    'about' => 'SerieAVN pha bóng đá Ý như pha cà phê: ít lời, đủ vị, có lịch, kết quả và thứ hạng của hai mươi đội.',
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
        135,
        39,
        2,
        140,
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
            'football/standings/135.json',
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-thi-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 135,
            ),
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
            'args' => array(
                'league' => 135,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
            'args' => array(
                'league' => 135,
            ),
        ),
        'teams' => array(
            'page' => 'doi-bong',
            'view' => 'teams',
            'args' => array(
                'league' => 135,
            ),
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
            'args' => array(
                'league' => 135,
            ),
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
            'args' => array(
                'league' => 135,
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
    'content' => '00cea3ff83d0',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
