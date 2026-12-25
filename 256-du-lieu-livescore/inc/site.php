<?php
defined('ABSPATH') || exit;

const S193_STORE = '256-du-lieu-livescore';
const S193_SITE = array(
    'brand' => 'Luồng Tỷ Số',
    'color' => '#0b1020',
    'title' => 'Dữ liệu livescore đi từ nguồn tới màn hình | Luồng Tỷ Số',
    'desc' => 'Xem dữ liệu livescore chảy từ tệp nguồn qua từng trạng thái trận tới bảng tỷ số: trận đang chạy, trận vừa chốt, đường dẫn và nghĩa từng trường.',
    'about' => 'Luồng Tỷ Số vẽ lại quãng đường của một tỷ số, từ tệp JSON tới dòng chữ bạn đọc trên màn hình.',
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
        'modules/apidocs',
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
            'football/fixtures/{-1}.json',
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/live.json',
        ),
    ),
    'views' => array(
        'api-docs' => array(
            'page' => 'duong-dan-du-lieu',
        ),
        'schema' => array(
            'page' => 'tu-dien-truong',
        ),
        'api-status' => array(
            'page' => 'tinh-trang-nguon',
        ),
        'live' => array(
            'page' => 'ty-so-dang-chay',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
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
    'content' => '64be5542caf2',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
