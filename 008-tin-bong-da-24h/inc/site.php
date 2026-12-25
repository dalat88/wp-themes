<?php
defined('ABSPATH') || exit;

const S141_STORE = '008-tin-bong-da-24h';
const S141_SITE = array(
    'brand' => 'Bản Tin Cỏ',
    'color' => '#d90429',
    'title' => 'Tin bóng đá 24h theo giờ thi đấu | Bản Tin Cỏ',
    'desc' => 'Tìm trận theo giờ Việt Nam trên Bản Tin Cỏ, xem tỷ số hiệp một, kết quả và đối chiếu thông tin trong ngày với lịch thi đấu.',
    'about' => 'Bản Tin Cỏ xếp trận đấu, video và bài viết theo giờ Việt Nam để bạn nắm một ngày bóng đá trong vài phút.',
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
            'football/hot.json',
            'football/live.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/39.json',
            'football/standings/78.json',
            'football/video/live.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'dang-da',
        ),
        'video' => array(
            'page' => 'video',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'standings' => array(
            'page' => 'bxh',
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
    'content' => '3071755c80c7',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
