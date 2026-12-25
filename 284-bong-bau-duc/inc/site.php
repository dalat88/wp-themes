<?php
defined('ABSPATH') || exit;

const S179_STORE = '284-bong-bau-duc';
const S179_SITE = array(
    'brand' => 'Vạch Mười Thước',
    'color' => '#10331f',
    'title' => 'Bóng bầu dục: lịch, tỷ số và luật ba môn | Vạch Mười Thước',
    'desc' => 'Phân biệt bóng bầu dục Mỹ, rugby và bóng đá Úc qua kích thước sân, cách ghi điểm và số người; kèm lịch, tỷ số từng hiệp theo giờ Việt Nam.',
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
    'content' => 'b1a7ac7b8c0e',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
