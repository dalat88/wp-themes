<?php
defined('ABSPATH') || exit;

const S221_STORE = '140-soikeo247';
const S221_SITE = array(
    'brand' => 'SoiKeo247',
    'color' => '#1e6f50',
    'title' => 'Soi kèo bóng đá theo phong độ và đối đầu | SoiKeo247',
    'desc' => 'Đọc hai trang sổ để tách bàn đội ghi, tổng bàn mỗi trận và mức giá tại thời điểm xem.',
    'about' => 'SoiKeo247 chép lại phong độ, đối đầu và giá trước trận thành từng trang đôi để bạn tự so. Trang không nhận cược và không khuyên ai đặt cược.',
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
        'tips' => array(
            'page' => 'soi-keo',
            'view' => 'tips',
        ),
        'odds' => array(
            'page' => 'ty-le-keo',
            'view' => 'odds',
        ),
        'odds-live' => array(
            'page' => 'keo-live',
            'view' => 'odds-live',
        ),
        'form' => array(
            'page' => 'phong-do',
            'view' => 'form',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
            'view' => 'h2h',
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
    'content' => '182feca67613',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
