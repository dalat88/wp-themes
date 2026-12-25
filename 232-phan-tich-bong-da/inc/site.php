<?php
defined('ABSPATH') || exit;

const S133_STORE = '232-phan-tich-bong-da';
const S133_SITE = array(
    'brand' => 'Bảng Chiến Thuật',
    'color' => '#123c35',
    'title' => 'Phân tích bóng đá qua đội hình và số liệu | Bảng Chiến Thuật',
    'desc' => 'So hàng công với hàng thủ đối phương, đọc sơ đồ xuất phát và tìm tình huống cần xem lại.',
    'about' => 'Bảng Chiến Thuật dịch số bàn thắng, bàn thua và phong độ thành vị trí trên mặt bảng. Mỗi nét vẽ đều tính từ trận đã có kết quả.',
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
            'football/standings/39.json',
        ),
        'leagues' => array(
            39,
        ),
    ),
    'views' => array(
        'stats' => array(
            'page' => 'so-lieu',
        ),
        'lineups' => array(
            'page' => 'doi-hinh-ra-san',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
        ),
        'h2h' => array(
            'page' => 'lich-su-doi-dau',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'standings' => array(
            'page' => 'bxh',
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
    'content' => '73cc1c7604c5',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
