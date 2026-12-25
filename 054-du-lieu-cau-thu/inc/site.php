<?php
defined('ABSPATH') || exit;

const S195_STORE = '054-du-lieu-cau-thu';
const S195_SITE = array(
    'brand' => 'Hồ Sơ Cầu Thủ',
    'color' => '#4a5d23',
    'title' => 'Hồ Sơ Cầu Thủ và số liệu trên 90 phút',
    'desc' => 'Đọc phiếu ghi bàn, kiểm tra tổng phút thi đấu và tìm lại tên cầu thủ trong danh sách ra sân.',
    'about' => 'Mỗi người một phiếu: ảnh, đội đang khoác áo và những con số nguồn đã chốt. Trang không chấm điểm theo cảm tính.',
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
            'football/hot.json',
            'football/leagues.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            2,
            39,
            61,
            78,
            135,
            140,
        ),
    ),
    'views' => array(
        'api-docs' => array(
            'page' => 'tai-lieu-api',
        ),
        'schema' => array(
            'page' => 'tu-dien-truong',
        ),
        'api-status' => array(
            'page' => 'tinh-trang-nguon',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
        ),
        'lineups' => array(
            'page' => 'doi-hinh-ra-san',
        ),
        'stats' => array(
            'page' => 'thong-ke',
        ),
        'standings' => array(
            'page' => 'bang-diem',
        ),
        'league' => array(
            'page' => 'giai',
        ),
        'match' => array(
            'page' => 'tran-dau',
        ),
        'team' => array(
            'page' => 'doi-bong',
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
    'content' => '19eb2abcd61d',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
