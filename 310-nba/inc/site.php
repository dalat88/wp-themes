<?php
defined('ABSPATH') || exit;

const S172_STORE = '310-nba';
const S172_SITE = array(
    'brand' => 'Hiệp Bốn',
    'color' => '#0a0a12',
    'title' => 'NBA hôm nay: tỷ số, điểm từng hiệp | Hiệp Bốn',
    'desc' => 'Tỷ số NBA sáng nay theo giờ Việt Nam: điểm bốn hiệp, cách biệt sau mỗi hiệp, giờ các trận kế tiếp và bài giải thích luật, draft, quỹ lương.',
    'about' => 'Hiệp Bốn treo điểm NBA lên một bảng duy nhất: ai dẫn sau hiệp nào, thắng bao nhiêu, trận kế tiếp mấy giờ.',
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
            'page' => 'bang-dau-hom-nay',
            'view' => 'sport-day',
            'args' => array(
                'sports' => array(
                    'basketball',
                ),
                'league' => 'NBA',
            ),
        ),
        'sport-done' => array(
            'page' => 'ket-qua',
            'view' => 'sport-day',
            'args' => array(
                'state' => 'ft',
                'sports' => array(
                    'basketball',
                ),
                'league' => 'NBA',
            ),
        ),
        'sport-stats' => array(
            'page' => 'so-lieu',
            'view' => 'sport-stats',
            'args' => array(
                'sports' => array(
                    'basketball',
                ),
                'league' => 'NBA',
            ),
        ),
        'all-ball' => array(
            'page' => 'bong-ro-cac-giai',
            'view' => 'sport-day',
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
    'content' => '7c22892962d4',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
