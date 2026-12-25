<?php
defined('ABSPATH') || exit;

const S179_STORE = '284-bong-bau-duc';
const S179_SITE = array(
    'brand' => 'Vạch Mười Thước',
    'color' => '#10331f',
    'title' => 'Vạch Mười Thước | Bóng bầu dục Mỹ, rugby và bóng đá Úc',
    'desc' => 'Tìm đúng môn rồi đọc bốn phần điểm của Oregon State và Stanford.',
    'about' => 'Vạch Mười Thước đi dọc một sân bóng bầu dục, cứ mười yard là một phần: tỷ số, kích thước sân, cách tính điểm, bốn lần tấn công.',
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
        'modules/sports',
        'modules/views-common',
        'modules/views-sports',
        'modules/look',
    ),
    'feeds' => array(
        'sports',
    ),
    'probe' => 'sports/{day}.json',
    'sports' => array(
        'afl',
        'nfl',
        'rugby',
    ),
    'warm' => array(
        'feeds' => array(
            'sports/{-1}.json',
            'sports/{-2}.json',
            'sports/{0}.json',
            'sports/{1}.json',
        ),
    ),
    'views' => array(
        'sport-day' => array(
            'page' => 'cac-tran',
            'view' => 'sport-day',
            'args' => array(
                'sports' => array(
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
                    'nfl',
                    'rugby',
                    'afl',
                ),
            ),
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
    'content' => '4a6e81643c74',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
