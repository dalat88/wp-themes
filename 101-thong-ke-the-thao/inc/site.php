<?php
defined('ABSPATH') || exit;

const S199_STORE = '101-thong-ke-the-thao';
const S199_SITE = array(
    'brand' => 'Đo Sân',
    'color' => '#0b7a75',
    'title' => 'So sánh số liệu thể thao theo môn | Đo Sân',
    'desc' => 'Đọc tỷ lệ thắng theo số trận, xem tổng điểm và so khoảng cách giữa hai đội.',
    'about' => 'Đo Sân tính lại vài con số cơ bản từ tỷ số cuối của nhiều môn, luôn ghi kèm số trận đã dùng để bạn biết mẫu lớn hay nhỏ.',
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
            'sports/{-2}.json',
            'sports/{0}.json',
        ),
    ),
    'views' => array(
        'sport-day' => array(
            'page' => 'bang-dau-hom-nay',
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
            'page' => 'da-xong',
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
            'page' => 'thong-ke',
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
            'page' => 'bang-diem',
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
    'content' => '7efa5cbe0169',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
