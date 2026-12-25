<?php
defined('ABSPATH') || exit;

const S140_STORE = '164-tin-tuc-truoc-tran-dau';
const S140_SITE = array(
    'brand' => 'Trước Giờ G',
    'color' => '#0f1115',
    'title' => 'Trước Giờ G | Hồ sơ trước trận đấu',
    'desc' => 'Xem thời gian còn lại và kiểm tra sáu mục thông tin của từng cặp đấu.',
    'about' => 'Trước Giờ G theo dõi những gì cần biết trước một trận: sân nào, ai cầm còi, ai đá chính. Mục nào chưa có tin thì để trống, không điền cho đủ.',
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
        'lineups' => array(
            'page' => 'doi-hinh',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
        ),
        'predict' => array(
            'page' => 'kha-nang-thang',
        ),
        'live' => array(
            'page' => 'ty-so-truc-tuyen',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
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
    'content' => '83120c9d6b30',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
