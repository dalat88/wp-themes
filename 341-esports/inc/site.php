<?php
defined('ABSPATH') || exit;

const S181_STORE = '341-esports';
const S181_SITE = array(
    'brand' => 'Tổng Đài Esports',
    'color' => '#0d0b1a',
    'title' => 'Esports hôm nay: tỷ số 13 bộ môn | Tổng Đài Esports',
    'desc' => 'Theo dõi esports trên một bức tường màn hình: CS2, Dota 2, Valorant, LMHT, MLBB và các game khác, kèm tỷ số, giờ đấu Việt Nam và kết quả vừa xong.',
    'about' => 'Mỗi bộ môn giữ một khung hình riêng. Khung nào không có trận sẽ ghi rõ là đang trống, không lấp bằng trận mẫu.',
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
        'back' => 10,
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
            'esports/{7}.json',
        ),
    ),
    'views' => array(
        'es-day' => array(
            'page' => 'lich-va-ty-so',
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
    'content' => '2dfac8111f95',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
