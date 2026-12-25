<?php
defined('ABSPATH') || exit;

const S138_STORE = '306-phong-do-doi-bong';
const S138_SITE = array(
    'brand' => 'Chuỗi Trận',
    'color' => '#5a4fcf',
    'title' => 'Phong độ đội bóng qua mười trận gần nhất | Chuỗi Trận',
    'desc' => 'Phong độ đội bóng xâu thành chuỗi hạt: thắng nằm cao, hoà ở giữa, thua xuống thấp. Xem mười trận gần nhất, chuỗi đang dài nhất và lịch sắp đá.',
    'about' => 'Chuỗi Trận xâu kết quả của từng đội lên một sợi dây. Hạt to là trận cách biệt, hạt thấp là trận thua, nhìn qua là thấy đội đang lên hay xuống.',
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
            'football/leagues.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            39,
            61,
            78,
            135,
            140,
        ),
    ),
    'views' => array(
        'form' => array(
            'page' => 'phong-do',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
        ),
        'standings' => array(
            'page' => 'thu-hang',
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
    'content' => 'ce9ff45a388c',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
