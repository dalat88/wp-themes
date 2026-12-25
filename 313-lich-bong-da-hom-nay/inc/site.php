<?php
defined('ABSPATH') || exit;

const S112_STORE = '313-lich-bong-da-hom-nay';
const S112_SITE = array(
    'brand' => 'Giờ Bóng Lăn',
    'color' => '#111418',
    'title' => 'Lịch bóng đá hôm nay theo từng giờ | Giờ Bóng Lăn',
    'desc' => 'Lịch bóng đá hôm nay trải trên một trục giờ từ sáng tới khuya. Kéo ngang để thấy giờ nào có trận, đội nào đá và tỷ số đang chạy.',
    'about' => 'Giờ Bóng Lăn đặt mọi trận trong ngày lên một trục giờ. Vạch cam là lúc này, bên phải vạch là những trận bạn còn kịp xem.',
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
            'football/fixtures/{0}.json',
            'football/hot.json',
        ),
    ),
    'views' => array(
        'fixtures' => array(
            'page' => 'lich-thi-dau',
        ),
        'live' => array(
            'page' => 'truc-tiep',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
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
        'predict' => array(
            'page' => 'du-doan',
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
    'content' => '77b044df9a54',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
