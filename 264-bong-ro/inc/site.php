<?php
defined('ABSPATH') || exit;

const S171_STORE = '264-bong-ro';
const S171_SITE = array(
    'brand' => 'Sàn Gỗ',
    'color' => '#f3dfc1',
    'title' => 'Sàn Gỗ | Bóng rổ từng hiệp và giờ nhảy bóng',
    'desc' => 'Tìm lại năm điểm cách biệt của Clippers hoặc xem đội nào sắp ra sân.',
    'about' => 'Sàn Gỗ ghi lại giờ bóng nảy, điểm từng hiệp và cách biệt của các trận bóng rổ quanh hôm nay.',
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
        'basketball',
    ),
    'warm' => array(
        'feeds' => array(
            'sports/{-1}.json',
            'sports/{0}.json',
            'sports/{1}.json',
        ),
    ),
    'views' => array(
        'sport-day' => array(
            'page' => 'lich-va-ty-so',
            'view' => 'sport-day',
            'args' => array(
                'sports' => array(
                    'basketball',
                ),
            ),
        ),
        'sport-done' => array(
            'page' => 'da-xong',
            'view' => 'sport-day',
            'args' => array(
                'state' => 'ft',
                'sports' => array(
                    'basketball',
                ),
            ),
        ),
        'sport-stats' => array(
            'page' => 'thong-ke',
            'view' => 'sport-stats',
            'args' => array(
                'sports' => array(
                    'basketball',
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
    'content' => '68f3cc0089df',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
