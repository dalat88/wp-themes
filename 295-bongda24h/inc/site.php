<?php
defined('ABSPATH') || exit;

const S203_STORE = '295-bongda24h';
const S203_SITE = array(
    'brand' => 'BongDa24h',
    'color' => '#12263f',
    'title' => 'Bóng đá hôm nay: lịch, tỷ số và kết quả | BongDa24h',
    'desc' => 'Bóng đá hôm nay gói trong một mặt đồng hồ: bao nhiêu trận đã xong, đang đá, sắp đá. Bấm ngày trên vành để xem kết quả cũ hoặc lịch sáu ngày tới.',
    'about' => 'BongDa24h chia bóng đá theo ngày: trận đã xong, trận đang đá và trận sắp tới giờ. Mọi mốc giờ tính theo Việt Nam, số liệu đọc từ api.383.im.',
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
        'modules/pool',
        'modules/video',
        'modules/stories',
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
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'tonight' => array(
            'page' => 'bong-da-dem-nay',
            'view' => 'tonight',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'odds' => array(
            'page' => 'ty-le-keo',
            'view' => 'odds',
        ),
        'stories' => array(
            'page' => 'tin-bong-da',
            'view' => 'stories',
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
    'content' => 'd58f93f99f6a',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
