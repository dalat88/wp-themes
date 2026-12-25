<?php
defined('ABSPATH') || exit;

const S130_STORE = '319-hieu-so-ban-thang';
const S130_SITE = array(
    'brand' => 'Cộng Trừ',
    'color' => '#1d4ed8',
    'title' => 'Hiệu số bàn thắng theo giải | Cộng Trừ',
    'desc' => 'Đọc thanh hiệu số âm dương và so vị trí theo điểm của Brighton, Arsenal cùng các đội Ngoại hạng Anh.',
    'about' => 'Cộng Trừ chỉ làm một phép tính: lấy bàn ghi trừ bàn thua, rồi đặt từng đội lên trục số để thấy ai dư, ai thiếu.',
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
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/3.json',
            'football/standings/340.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            2,
            3,
            39,
            61,
            78,
            135,
            140,
            340,
        ),
    ),
    'views' => array(
        'standings' => array(
            'page' => 'thu-hang',
        ),
        'stats' => array(
            'page' => 'so-lieu',
        ),
        'form' => array(
            'page' => 'phong-do',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
        ),
        'leagues' => array(
            'page' => 'cac-giai',
        ),
        'league' => array(
            'page' => 'xem-giai',
        ),
        'match' => array(
            'page' => 'tran',
        ),
        'team' => array(
            'page' => 'doi',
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
    'content' => 'd48cf95610fc',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
