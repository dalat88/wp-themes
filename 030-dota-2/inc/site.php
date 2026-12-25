<?php
defined('ABSPATH') || exit;

const S185_STORE = '030-dota-2';
const S185_SITE = array(
    'brand' => 'Hai Phe',
    'color' => '#24380f',
    'title' => 'Hai Phe | Lịch Dota 2 và kết quả từng ván',
    'desc' => 'Tìm loạt đấu Dota 2 theo ngày, kiểm tra đội thắng từng ván và so số trận thắng với thành tích ván của mỗi đội.',
    'about' => 'Hai Phe gom các giải Dota 2 lớn nhỏ vào một dòng thời gian. Đội bên trái, đội bên phải, tỷ số nằm giữa dòng.',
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
        'modules/esports',
        'modules/views-common',
        'modules/views-esports',
        'modules/look',
    ),
    'feeds' => array(
        'esports',
    ),
    'probe' => 'esports/{day}.json',
    'esports' => array(
        'game' => 'dota2',
        'back' => 45,
    ),
    'warm' => array(
        'feeds' => array(
            'esports/{-1}.json',
            'esports/{0}.json',
            'esports/{10}.json',
            'esports/{1}.json',
            'esports/{2}.json',
            'esports/{3}.json',
            'esports/{4}.json',
            'esports/{5}.json',
            'esports/{6}.json',
            'esports/{7}.json',
            'esports/{8}.json',
            'esports/{9}.json',
        ),
    ),
    'views' => array(
        'es-day' => array(
            'page' => 'cac-tran',
        ),
        'es-results' => array(
            'page' => 'da-dau-xong',
        ),
        'es-leagues' => array(
            'page' => 'cac-giai',
        ),
        'es-teams' => array(
            'page' => 'thanh-tich-doi',
        ),
        'es-match' => array(
            'page' => 'tran',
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
    'content' => 'aeb910c2f4e1',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
