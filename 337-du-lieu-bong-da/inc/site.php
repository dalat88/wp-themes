<?php
defined('ABSPATH') || exit;

const S191_STORE = '337-du-lieu-bong-da';
const S191_SITE = array(
    'brand' => 'Kho Cỏ',
    'color' => '#3d2c1e',
    'title' => 'Dữ liệu bóng đá: tra trận, giải và số mùa | Kho Cỏ',
    'desc' => 'Kho Cỏ xếp dữ liệu bóng đá thành từng ngăn: lịch và tỷ số hôm nay, bảng điểm, con số cả mùa, kèm từ điển trường và mẫu JSON đọc từ nguồn.',
    'about' => 'Kho Cỏ ghi mỗi trận thành một phiếu và cất theo giải. Số nào có trên phiếu đều đọc từ nguồn, ô trống nghĩa là nguồn chưa ghi.',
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
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/39.json',
        ),
        'leagues' => array(
            39,
        ),
    ),
    'views' => array(
        'api-docs' => array(
            'page' => 'kham-pha-du-lieu',
        ),
        'schema' => array(
            'page' => 'tu-dien-truong',
        ),
        'api-status' => array(
            'page' => 'tinh-trang-nguon',
        ),
        'live' => array(
            'page' => 'dang-da',
        ),
        'standings' => array(
            'page' => 'bang-diem',
        ),
        'stats' => array(
            'page' => 'con-so',
        ),
        'fixtures' => array(
            'page' => 'lich-da-bong',
        ),
        'league' => array(
            'page' => 'trang-giai',
        ),
        'match' => array(
            'page' => 'chi-tiet-tran',
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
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
    'content' => '8fa7799f66e2',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
