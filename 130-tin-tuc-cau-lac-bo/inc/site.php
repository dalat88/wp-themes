<?php
defined('ABSPATH') || exit;

const S148_STORE = '130-tin-tuc-cau-lac-bo';
const S148_SITE = array(
    'brand' => 'Nhà Câu Lạc Bộ',
    'color' => '#2a1a12',
    'title' => 'Theo dõi đội bóng trong và ngoài sân | Nhà Câu Lạc Bộ',
    'desc' => 'Chọn câu lạc bộ để xem trận vừa đá, đối thủ sắp gặp và tìm hiểu cách đội vận hành.',
    'about' => 'Nhà Câu Lạc Bộ treo huy hiệu của từng đội lên một bức tường và gom số liệu, lịch đấu của đội đó vào ngay phía sau.',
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
            'football/standings/340.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            39,
        ),
    ),
    'views' => array(
        'form' => array(
            'page' => 'phong-do',
        ),
        'stats' => array(
            'page' => 'so-lieu',
        ),
        'video' => array(
            'page' => 'xem-video',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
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
    'content' => '51937ace5796',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
