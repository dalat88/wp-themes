<?php
defined('ABSPATH') || exit;

const S177_STORE = '307-bong-chuyen';
const S177_SITE = array(
    'brand' => 'Chắn Lưới',
    'color' => '#1864ab',
    'title' => 'Bóng chuyền hôm nay: lịch, tỷ số theo set | Chắn Lưới',
    'desc' => 'Lịch bóng chuyền hôm nay theo giờ Việt Nam, tỷ số set của các giải câu lạc bộ, đếm trận 3-0, 3-1, 3-2 và bài giải thích luật, vị trí, kỹ thuật.',
    'about' => 'Chắn Lưới xếp mỗi trận bóng chuyền lên hai phía của một tấm lưới: đội chủ nhà ở trên, đội khách ở dưới, số set nằm sát mép băng.',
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
        'volleyball',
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
                    'volleyball',
                ),
            ),
        ),
        'sport-done' => array(
            'page' => 'da-xong',
            'view' => 'sport-day',
            'args' => array(
                'state' => 'ft',
                'sports' => array(
                    'volleyball',
                ),
            ),
        ),
        'sport-stats' => array(
            'page' => 'thong-ke',
            'view' => 'sport-stats',
            'args' => array(
                'sports' => array(
                    'volleyball',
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
    'content' => 'ee9b9be19471',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
