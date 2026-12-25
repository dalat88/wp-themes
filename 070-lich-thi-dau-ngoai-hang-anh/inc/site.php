<?php
defined('ABSPATH') || exit;

const S115_STORE = '070-lich-thi-dau-ngoai-hang-anh';
const S115_SITE = array(
    'brand' => 'Sương London',
    'color' => '#37007d',
    'title' => 'Lịch thi đấu Ngoại hạng Anh theo vòng | Sương London',
    'desc' => 'Tìm giờ bóng lăn ở Việt Nam, sân thi đấu và lịch kế tiếp của từng đội. Đối chiếu số trận đã chơi với bảng điểm Ngoại hạng Anh.',
    'about' => 'Sương London vẽ mùa giải Anh như một tuyến tàu 38 ga, mỗi ga là một vòng. Ga đang sáng là vòng gần nhất với hôm nay.',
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
        40,
        45,
        2,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/39.json',
            'football/video/all.json',
            'football/video/live.json',
        ),
        'leagues' => array(
            39,
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'cac-vong-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 39,
            ),
        ),
        'league' => array(
            'page' => 'toan-canh-mua',
            'view' => 'league',
            'args' => array(
                'league' => 39,
            ),
        ),
        'standings' => array(
            'page' => 'bang-diem',
            'args' => array(
                'league' => 39,
            ),
        ),
        'scorers' => array(
            'page' => 'ghi-ban',
            'args' => array(
                'league' => 39,
            ),
        ),
        'stats' => array(
            'page' => 'so-lieu',
            'args' => array(
                'league' => 39,
            ),
        ),
        'form' => array(
            'page' => 'phong-do-doi',
            'args' => array(
                'league' => 39,
            ),
        ),
        'team' => array(
            'page' => 'doi',
        ),
        'match' => array(
            'page' => 'tran',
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
    'content' => '2ac473c481ac',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
