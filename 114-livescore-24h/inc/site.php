<?php
defined('ABSPATH') || exit;

const S106_STORE = '114-livescore-24h';
const S106_SITE = array(
    'brand' => 'Trực 24',
    'color' => '#0a1628',
    'title' => 'Trực 24 – Livescore theo từng khung giờ',
    'desc' => 'Đọc mặt đồng hồ, tìm trận còn đang đá và tra kết quả khi buổi xem kéo qua nửa đêm.',
    'about' => 'Trực 24 chia ngày bóng đá thành bốn ca: đêm, sáng, chiều, tối, rồi xếp trận vào đúng giờ bóng lăn.',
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
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/live.json',
            'football/standings/39.json',
            'football/video/live.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'dang-da',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'standings' => array(
            'page' => 'thu-hang',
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
        'video' => array(
            'page' => 'xem-video',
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
    'content' => '8ff1cc2f60b4',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
