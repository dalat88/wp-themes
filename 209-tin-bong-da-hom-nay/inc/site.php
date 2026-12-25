<?php
defined('ABSPATH') || exit;

const S142_STORE = '209-tin-bong-da-hom-nay';
const S142_SITE = array(
    'brand' => 'Sáng Nay Bóng Lăn',
    'color' => '#f4efe6',
    'title' => 'Tin bóng đá hôm nay và kết quả đêm qua | Sáng Nay Bóng Lăn',
    'desc' => 'Đọc tỷ số buổi sáng, chọn video theo thời lượng và tìm các trận còn chờ bóng lăn trong ngày.',
    'about' => 'Mỗi sáng một trang: đêm qua đá ra sao, hôm nay đá lúc nào, và một bài đáng đọc cùng ly cà phê.',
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
        'modules/video',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
    ),
    'feeds' => array(
        'football',
        'video',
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
            'football/leagues.json',
            'football/standings/39.json',
            'football/video/live.json',
        ),
        'leagues' => array(
            39,
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'truc-tiep',
        ),
        'video' => array(
            'page' => 'xem-video',
        ),
        'form' => array(
            'page' => 'phong-do',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'standings' => array(
            'page' => 'thu-hang',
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
    'content' => '4d5bb7562563',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
