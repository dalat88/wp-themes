<?php
defined('ABSPATH') || exit;

const S137_STORE = '187-lich-su-doi-dau';
const S137_SITE = array(
    'brand' => 'Duyên Nợ',
    'color' => '#0b3c5d',
    'title' => 'Duyên Nợ | Lịch sử đối đầu bóng đá theo cặp',
    'desc' => 'Đọc số lần thắng của hai đội, tìm trận hòa và đối chiếu sân nhà qua từng cuộc gặp trên Duyên Nợ.',
    'about' => 'Duyên Nợ đặt hai đội ở hai bên một đường kẻ rồi đếm xem ai từng thắng nhiều hơn. Quá khứ kể lại chuyện cũ, không quyết định trận sắp tới.',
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
        'modules/football',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
    ),
    'feeds' => array(
        'football',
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
            'football/hot.json',
            'football/leagues.json',
            'football/standings/39.json',
        ),
        'leagues' => array(
            39,
        ),
    ),
    'views' => array(
        'h2h' => array(
            'page' => 'lich-su-doi-dau',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
        ),
        'results' => array(
            'page' => 'da-ket-thuc',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'standings' => array(
            'page' => 'bxh',
        ),
        'league' => array(
            'page' => 'trang-giai',
        ),
        'match' => array(
            'page' => 'chi-tiet-tran',
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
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
    'content' => 'ea5da0e030f3',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
