<?php
defined('ABSPATH') || exit;

const S246_STORE = '277-banthang24h';
const S246_SITE = array(
    'brand' => 'BanThang24h',
    'color' => '#0353a4',
    'title' => 'Bàn thắng đẹp: video bàn thắng hôm nay, ai ghi phút mấy',
    'desc' => 'Bàn thắng đẹp và video bàn thắng hôm nay treo trên một tấm lưới: chọn quả bóng để xem clip, dò vạch phút để biết ai vừa ghi bàn.',
    'about' => 'BanThang24h chỉ quan tâm tới khoảnh khắc bóng chạm lưới: ai sút, phút bao nhiêu, có clip hay không.',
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
        'highlights' => array(
            'page' => 'ban-thang-dep',
            'view' => 'highlights',
            'args' => array(
                'sets' => array(
                    'Bàn thắng' => 'bàn thắng|siêu phẩm|ghi bàn|lập công',
                    'Highlight các trận' => 'highlights?',
                ),
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
        ),
        'replay' => array(
            'page' => 'xem-lai-bong-da',
            'view' => 'replay',
        ),
        'best' => array(
            'page' => 'cau-thu-hay-nhat',
            'view' => 'best',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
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
    'content' => 'e9b4170c3540',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
