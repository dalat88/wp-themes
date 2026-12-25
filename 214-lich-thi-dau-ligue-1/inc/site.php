<?php
defined('ABSPATH') || exit;

const S120_STORE = '214-lich-thi-dau-ligue-1';
const S120_SITE = array(
    'brand' => 'Thứ Sáu Paris',
    'color' => '#5b2a86',
    'title' => 'Lịch thi đấu Ligue 1 theo ngày ở Paris | Thứ Sáu Paris',
    'desc' => 'Xem lịch trên áp phích mỗi ngày tại Pháp và chọn giờ bóng lăn theo đồng hồ Việt Nam.',
    'about' => 'Vòng đấu ở Pháp thường mở từ tối thứ Sáu, lúc Việt Nam đã sang thứ Bảy. Thứ Sáu Paris treo lịch Ligue 1 theo ngày bên đó và ghi giờ bên này.',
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
        61,
        2,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/61.json',
        ),
        'leagues' => array(
            61,
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'lich-tung-vong',
            'view' => 'rounds',
            'args' => array(
                'league' => 61,
            ),
        ),
        'league' => array(
            'page' => 'tong-quan-giai',
            'view' => 'league',
            'args' => array(
                'league' => 61,
            ),
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'args' => array(
                'league' => 61,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'args' => array(
                'league' => 61,
            ),
        ),
        'stats' => array(
            'page' => 'thong-ke',
            'args' => array(
                'league' => 61,
            ),
        ),
        'form' => array(
            'page' => 'phong-do',
            'args' => array(
                'league' => 61,
            ),
        ),
        'team' => array(
            'page' => 'doi-bong',
        ),
        'match' => array(
            'page' => 'tran-dau',
        ),
        'video' => array(
            'page' => 'video',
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
    'content' => '04461b9b0bca',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
