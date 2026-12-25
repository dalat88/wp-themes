<?php
defined('ABSPATH') || exit;

const S223_STORE = '243-tylekeo';
const S223_SITE = array(
    'brand' => 'TyLeKeo',
    'color' => '#107c41',
    'title' => 'TyLeKeo | Bảng tỷ lệ bóng đá theo dòng và cột',
    'desc' => 'Đọc giá trên thanh fx, chuyển bảng hiệp một và so chênh lệch theo điểm phần trăm.',
    'about' => 'TyLeKeo trải tỷ lệ của các trận sắp đá lên một bảng tính để so theo cột. Trang chỉ đọc số, không nhận cược và không thu tiền.',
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
        'odds' => array(
            'page' => 'ty-le-keo',
            'view' => 'odds',
        ),
        'half' => array(
            'page' => 'keo-hiep-1',
            'view' => 'odds',
            'args' => array(
                'markets' => array(
                    'h1_mw',
                    'h1_ah',
                    'h1_ou',
                ),
                'name' => 'Kèo hiệp 1',
            ),
        ),
        'odds-moves' => array(
            'page' => 'bien-dong-ty-le',
            'view' => 'odds-moves',
        ),
        'odds-live' => array(
            'page' => 'keo-live',
            'view' => 'odds-live',
        ),
        'scores' => array(
            'page' => 'du-doan-ti-so',
            'view' => 'scores',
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
    'content' => '1f42001c943c',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
