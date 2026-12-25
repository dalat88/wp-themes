<?php
defined('ABSPATH') || exit;

const S145_STORE = '074-bong-da-quoc-te';
const S145_SITE = array(
    'brand' => 'Năm Châu',
    'color' => '#f8fafc',
    'title' => 'Bóng đá quốc tế theo châu lục | Năm Châu',
    'desc' => 'Từ các sân châu Á đến những trận ở châu Mỹ, tìm lịch theo giờ Việt Nam và mở giải để theo dõi từng đội.',
    'about' => 'Năm Châu xếp trận đấu trong ngày theo châu lục để bạn thấy bóng đang lăn ở đâu trên bản đồ.',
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
        1,
        5,
        140,
        135,
        78,
        253,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/standings/188.json',
            'football/standings/253.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'ty-so-truc-tuyen',
        ),
        'video' => array(
            'page' => 'xem-video',
        ),
        'leagues' => array(
            'page' => 'cac-giai',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'standings' => array(
            'page' => 'bxh',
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
    'content' => '3baf05f465f3',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
