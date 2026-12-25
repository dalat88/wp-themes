<?php
defined('ABSPATH') || exit;

const S127_STORE = '032-thong-ke-cau-thu';
const S127_SITE = array(
    'brand' => 'Thẻ Cầu Thủ',
    'color' => '#1a1410',
    'title' => 'Thẻ Cầu Thủ | Bàn thắng, kiến tạo và số phút mỗi bàn',
    'desc' => 'Xem thẻ theo từng giải, so số trận và thời lượng ghi bàn, kiểm tra mốc dữ liệu trước khi đối chiếu hai cầu thủ.',
    'about' => 'Thẻ Cầu Thủ gom số liệu của chân sút thành bộ thẻ theo giải. Con số lấy từ nguồn, không có chỉ số chấm điểm tự nghĩ.',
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
            'football/leagues.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/3.json',
            'football/standings/340.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            2,
            3,
            39,
            61,
            78,
            135,
            140,
            340,
        ),
    ),
    'views' => array(
        'scorers' => array(
            'page' => 'ghi-ban',
        ),
        'lineups' => array(
            'page' => 'doi-hinh-ra-san',
        ),
        'stats' => array(
            'page' => 'so-lieu',
        ),
        'standings' => array(
            'page' => 'bang-diem',
        ),
        'fixtures' => array(
            'page' => 'lich-da-bong',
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
    'content' => 'e87ab76b5d50',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
