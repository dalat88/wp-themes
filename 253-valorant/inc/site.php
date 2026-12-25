<?php
defined('ABSPATH') || exit;

const S187_STORE = '253-valorant';
const S187_SITE = array(
    'brand' => 'Giao Tranh Đầu',
    'color' => '#0f1923',
    'title' => 'Valorant hôm nay: lịch đấu và kết quả | Giao Tranh Đầu',
    'desc' => 'Trận Valorant hôm nay và ba ngày tới theo giờ Việt Nam, tỷ số từng loạt VCT, đội thắng nhiều nhất mùa và bài giải thích luật, đặc vụ, kinh tế.',
    'about' => 'Giao Tranh Đầu ghép mỗi trận Valorant thành hai mảng màu đâm vào nhau. Xanh đen là đội xếp trước, đỏ là đội xếp sau.',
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
        'game' => 'valorant',
        'back' => 75,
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
            'esports/{8}.json',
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
    'content' => 'ee4fc291bf67',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
