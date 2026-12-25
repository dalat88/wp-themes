<?php
defined('ABSPATH') || exit;

const S227_STORE = '027-keolive';
const S227_SITE = array(
    'brand' => 'KeoLive',
    'color' => '#050c0a',
    'title' => 'KeoLive | Biểu đồ 1X2 và tỷ số trong trận',
    'desc' => 'Theo dõi ba đường chủ thắng, hòa và khách thắng, đối chiếu giá trước giờ đá với bảng trong trận và kiểm tra mốc cập nhật.',
    'about' => 'KeoLive theo dõi giá trong lúc bóng lăn và vẽ lại thành đường. Trang chỉ hiển thị số, không có nơi đặt cược.',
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
        'odds-live' => array(
            'page' => 'keo-live',
            'view' => 'odds-live',
        ),
        'centre' => array(
            'page' => 'truc-tiep-bong-da',
            'view' => 'centre',
        ),
        'odds' => array(
            'page' => 'ty-le-keo',
            'view' => 'odds',
        ),
        'odds-moves' => array(
            'page' => 'bien-dong-ty-le',
            'view' => 'odds-moves',
        ),
        'live' => array(
            'page' => 'livescore',
            'view' => 'live',
        ),
        'tips' => array(
            'page' => 'soi-keo',
            'view' => 'tips',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'odds',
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
    'content' => 'fce4a2697e79',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
