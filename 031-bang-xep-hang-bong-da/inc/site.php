<?php
defined('ABSPATH') || exit;

const S121_STORE = '031-bang-xep-hang-bong-da';
const S121_SITE = array(
    'brand' => 'Bậc Thang',
    'color' => '#1746a2',
    'title' => 'Bậc Thang | Bảng xếp hạng bóng đá theo giải',
    'desc' => 'Đọc điểm và thứ hạng của từng đội, so số trận còn thiếu và tìm kết quả làm đổi vị trí trong một vòng.',
    'about' => 'Bậc Thang đọc điểm số từ nguồn dữ liệu bóng đá rồi dựng lại thành những bậc cao thấp, để nhìn ra khoảng cách giữa hai đội trước khi đọc con số.',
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
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/3.json',
            'football/standings/340.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
    ),
    'views' => array(
        'standings' => array(
            'page' => 'bxh',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
        ),
        'scorers' => array(
            'page' => 'ghi-ban',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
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
    'content' => 'a43217118dff',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
