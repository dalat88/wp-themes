<?php
defined('ABSPATH') || exit;

const S171_STORE = '264-bong-ro';
const S171_SITE = array(
    'brand' => 'Sàn Gỗ',
    'color' => '#f3dfc1',
    'title' => 'Bóng rổ hôm nay: lịch, tỷ số từng hiệp | Sàn Gỗ',
    'desc' => 'Xem lịch bóng rổ hôm nay theo giờ Việt Nam, điểm từng hiệp của NBA, EuroLeague, NCAA và các giải khác, kèm bài giải thích luật cho người mới.',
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
    'content' => 'df35f628a567',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
