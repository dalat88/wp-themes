<?php
defined('ABSPATH') || exit;

const S109_STORE = '103-cap-nhat-ty-so-bong-da';
const S109_SITE = array(
    'brand' => 'Bàn Tin Tỷ Số',
    'color' => '#0047ff',
    'title' => 'Cập nhật tỷ số bóng đá theo phút | Bàn Tin Tỷ Số',
    'desc' => 'Tìm dòng tin đang đá, theo dõi thay đổi của từng sân và tra lại trận vừa kết thúc.',
    'about' => 'Bàn Tin Tỷ Số viết lại số liệu trận đấu thành câu ngắn, xếp theo giờ như cuộn giấy điện tín.',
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
            'football/fixtures/{0}.json',
            'football/standings/39.json',
            'football/video/live.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'bang-ty-so',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'standings' => array(
            'page' => 'bxh',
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
        'scorers' => array(
            'page' => 'ghi-ban',
        ),
        'video' => array(
            'page' => 'xem-video',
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
    'content' => '7b0d6adc887a',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
