<?php
defined('ABSPATH') || exit;

const S147_STORE = '218-bong-da-chau-au';
const S147_SITE = array(
    'brand' => 'Lục Địa Cỏ',
    'color' => '#1e1b4b',
    'title' => 'Bóng đá châu Âu qua năm giải quốc nội | Lục Địa Cỏ',
    'desc' => 'Theo dõi đội dẫn đầu trên bản đồ, so khoảng cách điểm và tìm lịch cúp giữa tuần.',
    'about' => 'Lục Địa Cỏ xếp năm giải lớn và ba cúp của châu Âu thành các tuyến màu để bạn đọc khỏi lạc giữa mùa.',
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
        'modules/video',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
    ),
    'feeds' => array(
        'football',
        'video',
    ),
    'probe' => 'football/hot.json',
    'top_leagues' => array(
        39,
        140,
        135,
        78,
        61,
        2,
        3,
        848,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/3.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
            'football/standings/848.json',
        ),
        'leagues' => array(
            39,
            61,
            78,
            135,
            140,
        ),
    ),
    'views' => array(
        'scorers' => array(
            'page' => 'vua-pha-luoi',
        ),
        'stats' => array(
            'page' => 'thong-ke',
        ),
        'video' => array(
            'page' => 'video',
        ),
        'leagues' => array(
            'page' => 'giai-dau',
        ),
        'fixtures' => array(
            'page' => 'lich-da-bong',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'standings' => array(
            'page' => 'bang-diem',
        ),
        'league' => array(
            'page' => 'giai',
        ),
        'match' => array(
            'page' => 'tran-dau',
        ),
        'team' => array(
            'page' => 'doi-bong',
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
    'content' => 'd684f8c205f6',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
