<?php
defined('ABSPATH') || exit;

const S226_STORE = '175-keochauau';
const S226_SITE = array(
    'brand' => 'KeoChauAu',
    'color' => '#12507b',
    'title' => 'KeoChauAu | Giá 1X2 hiệp một và cả trận',
    'desc' => 'Tra giá chủ thắng, hòa và khách thắng theo ngày, đọc biến động xác suất rồi đối chiếu với kết quả bóng đá trên KeoChauAu.',
    'about' => 'KeoChauAu chỉ theo một loại giá: thắng, hoà, thua sau 90 phút. Số liệu để đọc và so sánh, trang không nhận cược.',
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
            'page' => 'keo-chau-au',
            'view' => 'odds',
            'args' => array(
                'markets' => array(
                    'mw',
                    'h1_mw',
                    'dc',
                ),
                'name' => 'Kèo châu Âu',
            ),
        ),
        'odds-compare' => array(
            'page' => 'so-sanh-ty-le',
            'view' => 'odds-compare',
        ),
        'odds-moves' => array(
            'page' => 'bien-dong-ty-le',
            'view' => 'odds-moves',
        ),
        'predict' => array(
            'page' => 'du-doan-bong-da',
            'view' => 'predict',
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
    'content' => 'fdc3a96ef611',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
