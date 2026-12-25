<?php
defined('ABSPATH') || exit;

const S150_STORE = '179-video-bong-da';
const S150_SITE = array(
    'brand' => 'Phòng Chiếu Cỏ',
    'color' => '#0b0b0d',
    'title' => 'Phòng Chiếu Cỏ | Video bóng đá và tình huống đáng xem',
    'desc' => 'Chọn clip theo thời lượng, tra ngày thi đấu và đối chiếu những pha bóng trong bản dựng với diễn biến trên sân.',
    'about' => 'Phòng Chiếu Cỏ chọn video do kênh giữ bản quyền đăng, xếp theo hàng ghế để bạn xem và hiểu trận đấu.',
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
            'football/hot.json',
            'football/video/live.json',
            'football/video/news.json',
            'football/video/playlists.json',
        ),
    ),
    'views' => array(
        'video' => array(
            'page' => 'video',
        ),
        'live' => array(
            'page' => 'ty-so-truc-tuyen',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
        ),
        'results' => array(
            'page' => 'ket-qua',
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
    'content' => '0efb0317865c',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
