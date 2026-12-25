<?php
defined('ABSPATH') || exit;

const S186_STORE = '058-cs2';
const S186_SITE = array(
    'brand' => 'Khói Và Bom',
    'color' => '#0b2545',
    'title' => 'Khói Và Bom theo dõi lịch và kết quả CS2',
    'desc' => 'Tìm trận CS2 theo phòng giải, xem giờ Việt Nam và đối chiếu số bản đồ mỗi đội đã thắng.',
    'about' => 'Khói Và Bom dựng lịch CS2 như một bản vẽ mặt bằng. Phòng lớn là giải có trận hạng cao hơn, phòng nhỏ là giải phụ.',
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
        'game' => 'cs2',
        'back' => 30,
    ),
    'warm' => array(
        'feeds' => array(
            'esports/{-1}.json',
            'esports/{0}.json',
            'esports/{1}.json',
            'esports/{2}.json',
            'esports/{3}.json',
            'esports/{4}.json',
            'esports/{5}.json',
            'esports/{6}.json',
        ),
    ),
    'views' => array(
        'es-day' => array(
            'page' => 'lich-thi-dau',
        ),
        'es-results' => array(
            'page' => 'ket-qua',
        ),
        'es-leagues' => array(
            'page' => 'giai-dau',
        ),
        'es-teams' => array(
            'page' => 'cac-doi',
        ),
        'es-match' => array(
            'page' => 'tran-dau',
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
    'content' => 'c72061b1dcae',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
