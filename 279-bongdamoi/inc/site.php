<?php
defined('ABSPATH') || exit;

const S252_STORE = '279-bongdamoi';
const S252_SITE = array(
    'brand' => 'BongDaMoi',
    'color' => '#f6f8fc',
    'title' => 'Bóng đá mới nhất, hộp tin kết quả và video',
    'desc' => 'Bóng đá mới nhất xếp như hộp thư: tin từ trận vừa xong ở bên trái, tỷ số và chi tiết ở bên phải. Có video kênh chính chủ và lịch sắp đá, giờ Việt Nam.',
    'about' => 'BongDaMoi xếp tin bóng đá theo giờ, trận mới nhất nằm trên cùng. Tin lấy từ tỷ số đã chốt và video của kênh chính chủ.',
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
        'stories' => array(
            'page' => 'tin-bong-da',
            'view' => 'stories',
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
        ),
        'live' => array(
            'page' => 'livescore',
            'view' => 'live',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'best' => array(
            'page' => 'cau-thu-hay-nhat',
            'view' => 'best',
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
    'content' => '98cbd66d3f13',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
