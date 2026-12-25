<?php
defined('ABSPATH') || exit;

const S116_STORE = '226-lich-thi-dau-champions-league';
const S116_SITE = array(
    'brand' => 'Đêm Cúp Tai',
    'color' => '#050b2e',
    'title' => 'Lịch thi đấu Champions League theo giờ Việt Nam | Đêm Cúp Tai',
    'desc' => 'Tra trận mở màn lượt tới, chọn khung giờ xem Cúp C1 và tìm lại kết quả từng đêm trong chương trình mùa giải.',
    'about' => 'Đêm Cúp Tai soạn lịch Cúp C1 châu Âu thành tờ chương trình. Mỗi lượt trận là một hồi, 36 đội ngồi theo thứ hạng trên sơ đồ ghế.',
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
        2,
        3,
        848,
        17,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/2.json',
            'football/video/all.json',
        ),
        'leagues' => array(
            2,
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'vong-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 2,
            ),
        ),
        'league' => array(
            'page' => 'tong-quan-giai',
            'view' => 'league',
            'args' => array(
                'league' => 2,
            ),
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'args' => array(
                'league' => 2,
            ),
        ),
        'scorers' => array(
            'page' => 'chan-sut',
            'args' => array(
                'league' => 2,
            ),
        ),
        'stats' => array(
            'page' => 'con-so',
            'args' => array(
                'league' => 2,
            ),
        ),
        'form' => array(
            'page' => 'phong-do',
            'args' => array(
                'league' => 2,
            ),
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
        ),
        'match' => array(
            'page' => 'chi-tiet-tran',
        ),
        'video' => array(
            'page' => 'video-bong-da',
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
    'content' => '63ed56595be0',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
