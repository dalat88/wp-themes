<?php
defined('ABSPATH') || exit;

const S139_STORE = '066-doi-hinh-ra-san';
const S139_SITE = array(
    'brand' => 'Mười Một',
    'color' => '#0c3b2e',
    'title' => 'Mười Một và sơ đồ đội hình ra sân',
    'desc' => 'Nhìn từ thủ môn lên hàng công, dò số áo và phân biệt người đá chính với cầu thủ dự bị.',
    'about' => 'Mười Một xếp danh sách thi đấu lên mặt cỏ, đúng số áo và đúng chỗ đứng. Khi chưa có danh sách, trang để trống chứ không đoán tên.',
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
            'football/fixtures/{-1}.json',
            'football/fixtures/{0}.json',
            'football/hot.json',
        ),
    ),
    'views' => array(
        'lineups' => array(
            'page' => 'doi-hinh-ra-san',
        ),
        'live' => array(
            'page' => 'bang-ty-so',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'fixtures' => array(
            'page' => 'lich-da-bong',
        ),
        'standings' => array(
            'page' => 'bang-diem',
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
    'content' => 'a4c9ce38d168',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
