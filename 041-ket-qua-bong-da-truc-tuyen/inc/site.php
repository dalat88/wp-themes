<?php
defined('ABSPATH') || exit;

const S103_STORE = '041-ket-qua-bong-da-truc-tuyen';
const S103_SITE = array(
    'brand' => 'Chốt Trận',
    'color' => '#1d3557',
    'title' => 'Chốt Trận | Kết quả bóng đá và số trận còn chờ',
    'desc' => 'Tra tỷ số đã chốt, xem kết quả hiệp một và kiểm tra trận còn thiếu trước khi cộng số bàn trong ngày.',
    'about' => 'Chốt Trận ghi kết quả theo lối biên bản: mỗi trận một dòng, chỉ đóng dấu khi nguồn báo đã kết thúc.',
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
            'football/live.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'ty-so-dang-chay',
        ),
        'fixtures' => array(
            'page' => 'lich-da-bong',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'standings' => array(
            'page' => 'bang-diem',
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
        'scorers' => array(
            'page' => 'ghi-ban',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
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
    'content' => '25eedc187e2d',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
