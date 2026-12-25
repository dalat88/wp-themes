<?php
defined('ABSPATH') || exit;

const S222_STORE = '009-keonhacai';
const S222_SITE = array(
    'brand' => 'KeoNhaCai',
    'color' => '#0b0f14',
    'title' => 'Kèo nhà cái hôm nay | Bảng giá KeoNhaCai',
    'desc' => 'Tra giá chấp, tài xỉu và 1X2 theo trận trên KeoNhaCai. Xem mức thay đổi từ lúc mở bảng và đối chiếu các dòng giá.',
    'about' => 'KeoNhaCai xếp giá các trận sắp đá thành một bảng niêm yết để đọc nhanh hướng giá. Giá chỉ để tham khảo, trang không nhận lệnh đặt nào.',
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
        'odds-live' => array(
            'page' => 'keo-live',
            'view' => 'odds-live',
        ),
        'odds-moves' => array(
            'page' => 'bien-dong-ty-le',
            'view' => 'odds-moves',
        ),
        'odds-compare' => array(
            'page' => 'so-sanh-ty-le',
            'view' => 'odds-compare',
        ),
        'tips' => array(
            'page' => 'soi-keo',
            'view' => 'tips',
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
    'content' => 'f3a932503634',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
