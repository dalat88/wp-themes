<?php
defined('ABSPATH') || exit;

const S189_STORE = '273-mobile-legends';
const S189_SITE = array(
    'brand' => 'Năm Người Một Đường',
    'color' => '#15173d',
    'title' => 'Mobile Legends: lịch MPL, tỷ số MLBB | Năm Người Một Đường',
    'desc' => 'Lịch Mobile Legends theo giờ Việt Nam, tỷ số MPL Indonesia, Philippines, Malaysia, Campuchia, năm đội thắng nhiều và bài đọc về đường, tướng, cấm chọn.',
    'about' => 'Năm Người Một Đường xếp các trận Mobile Legends thành thẻ dọc, vuốt ngang để xem. Chấm tròn dưới mỗi thẻ là số ván đã thắng.',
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
        'game' => 'mlbb',
        'back' => 75,
    ),
    'warm' => array(
        'feeds' => array(
            'esports/{-1}.json',
            'esports/{0}.json',
            'esports/{10}.json',
            'esports/{11}.json',
            'esports/{12}.json',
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
            'page' => 'lich-thi-dau',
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
    'content' => 'c6bc8829a286',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
