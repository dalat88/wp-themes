<?php
defined('ABSPATH') || exit;

const S125_STORE = '189-thong-ke-bong-da';
const S125_SITE = array(
    'brand' => 'Số Bóng',
    'color' => '#fbfaf5',
    'title' => 'Số Bóng | Thống kê bóng đá qua biểu đồ và tỷ số',
    'desc' => 'Đếm các tỷ số thường gặp, đọc biểu đồ ghi bàn và thủng lưới rồi kiểm lại bình quân của từng giải.',
    'about' => 'Số Bóng là cuốn sổ ghi số liệu bóng đá. Mọi biểu đồ được vẽ từ kết quả đã chốt, bên lề có ghi chú chỗ nào nên dè chừng.',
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
        'stats' => array(
            'page' => 'con-so',
        ),
        'scorers' => array(
            'page' => 'chan-sut',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
        ),
        'standings' => array(
            'page' => 'bxh',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'leagues' => array(
            'page' => 'danh-sach-giai',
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
    'content' => '28ccd570e1e4',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
