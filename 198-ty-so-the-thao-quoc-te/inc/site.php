<?php
defined('ABSPATH') || exit;

const S200_STORE = '198-ty-so-the-thao-quoc-te';
const S200_SITE = array(
    'brand' => 'Khắp Sân',
    'color' => '#061a40',
    'title' => 'Khắp Sân | Tỷ số thể thao quốc tế theo môn và quốc gia',
    'desc' => 'Theo dõi bóng đá, bóng rổ và các môn có lịch trong ngày, tra đơn vị tính và mở riêng các trận thể thao điện tử.',
    'about' => 'Khắp Sân gom tỷ số theo nước tổ chức giải, để bạn thấy thể thao đang diễn ra ở đâu trên bản đồ chứ không chỉ ở vài giải lớn.',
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
        'modules/sports',
        'modules/esports',
        'modules/views-common',
        'modules/views-football',
        'modules/views-sports',
        'modules/views-esports',
        'modules/look',
        'modules/spots',
    ),
    'feeds' => array(
        'football',
        'sports',
        'esports',
    ),
    'probe' => 'football/hot.json',
    'sports' => array(
        'football',
        'basketball',
        'volleyball',
        'baseball',
        'hockey',
        'handball',
        'nfl',
        'rugby',
        'afl',
    ),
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
            'sports/{-1}.json',
            'sports/{0}.json',
        ),
    ),
    'views' => array(
        'sport-day' => array(
            'page' => 'cac-tran',
            'view' => 'sport-day',
            'args' => array(
                'sports' => array(
                    'football',
                    'basketball',
                    'volleyball',
                    'baseball',
                    'hockey',
                    'handball',
                    'nfl',
                    'rugby',
                    'afl',
                ),
            ),
        ),
        'sport-done' => array(
            'page' => 'ket-qua',
            'view' => 'sport-day',
            'args' => array(
                'state' => 'ft',
                'sports' => array(
                    'football',
                    'basketball',
                    'volleyball',
                    'baseball',
                    'hockey',
                    'handball',
                    'nfl',
                    'rugby',
                    'afl',
                ),
            ),
        ),
        'sport-stats' => array(
            'page' => 'so-lieu',
            'view' => 'sport-stats',
            'args' => array(
                'sports' => array(
                    'football',
                    'basketball',
                    'volleyball',
                    'baseball',
                    'hockey',
                    'handball',
                    'nfl',
                    'rugby',
                    'afl',
                ),
            ),
        ),
        'esports' => array(
            'page' => 'the-thao-dien-tu',
            'view' => 'es-day',
        ),
        'es-match' => array(
            'page' => 'tran-esports',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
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
    'content' => '5e3a1e308935',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
