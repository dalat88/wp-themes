<?php
defined('ABSPATH') || exit;

const S136_STORE = '107-nhan-dinh-tran-dau-hom-nay';
const S136_SITE = array(
    'brand' => 'Nháp Trước Giờ',
    'color' => '#8a5a34',
    'title' => 'Nhận định trận đấu hôm nay | Nháp Trước Giờ',
    'desc' => 'Chọn một cặp đấu, đọc năm kết quả gần đây và ghi lại điều cần kiểm tra khi có đội hình.',
    'about' => 'Nháp Trước Giờ ghim các trận trong ngày lên một tấm bảng. Trước trận là ghi chú ngắn, sau trận là tỷ số viết đè lên.',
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
            'football/odds/{0}.json',
        ),
    ),
    'views' => array(
        'predict' => array(
            'page' => 'du-doan',
        ),
        'lineups' => array(
            'page' => 'doi-hinh',
        ),
        'form' => array(
            'page' => 'phong-do',
        ),
        'live' => array(
            'page' => 'dang-da',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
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
    'content' => '5d6186affa8f',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
