<?php
defined('ABSPATH') || exit;

const S107_STORE = '298-livescore-mobile';
const S107_SITE = array(
    'brand' => 'Túi Tỷ Số',
    'color' => '#e11d68',
    'title' => 'Livescore mobile: tỷ số gọn trong một tay | Túi Tỷ Số',
    'desc' => 'Livescore mobile dựng như một ứng dụng: thanh tab dưới ngón cái, thẻ trận vuốt ngang, danh sách trận như hộp thư. Mở bằng trình duyệt, không cần cài.',
    'about' => 'Túi Tỷ Số làm cho người xem điểm bằng một tay: mọi nút hay dùng nằm ở nửa dưới màn hình.',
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
            'football/leagues.json',
            'football/live.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'truc-tiep',
        ),
        'fixtures' => array(
            'page' => 'lich-da-bong',
        ),
        'results' => array(
            'page' => 'da-ket-thuc',
        ),
        'standings' => array(
            'page' => 'bang-diem',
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
        'scorers' => array(
            'page' => 'chan-sut',
        ),
        'form' => array(
            'page' => 'phong-do-doi',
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
    'content' => '6d4ea8cd828d',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
