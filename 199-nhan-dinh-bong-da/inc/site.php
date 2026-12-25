<?php
defined('ABSPATH') || exit;

const S131_STORE = '199-nhan-dinh-bong-da';
const S131_SITE = array(
    'brand' => 'Góc Khán Đài',
    'color' => '#faf7f0',
    'title' => 'Góc Khán Đài | Đọc nhận định bóng đá qua dữ liệu trước trận',
    'desc' => 'Xem ba khả năng trên khán đài 100 ghế rồi đối chiếu phong độ, lịch sử gặp nhau và đội hình của hai đội.',
    'about' => 'Góc Khán Đài đọc trận đấu qua ba thứ kiểm được: phong độ, đối đầu và xác suất trước trận. Con số nào nguồn chưa có thì trang để trống.',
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
            'football/odds/{0}.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'predict' => array(
            'page' => 'kha-nang-thang',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
        ),
        'h2h' => array(
            'page' => 'lich-su-doi-dau',
        ),
        'lineups' => array(
            'page' => 'doi-hinh-ra-san',
        ),
        'fixtures' => array(
            'page' => 'lich-da-bong',
        ),
        'standings' => array(
            'page' => 'bang-diem',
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
    'content' => 'b6ed9828234b',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
