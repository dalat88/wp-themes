<?php
defined('ABSPATH') || exit;

const S190_STORE = '184-lich-thi-dau-esports';
const S190_SITE = array(
    'brand' => 'Lịch Vào Trận',
    'color' => '#6f42c1',
    'title' => 'Lịch Vào Trận | Lịch thi đấu esports theo ngày',
    'desc' => 'Chọn ô ngày, lọc trò chơi rồi tìm đội và giờ thi đấu theo giờ Việt Nam. Xem kết quả cả loạt và từng ván đã có dữ liệu.',
    'about' => 'Lịch Vào Trận tô màu từng ngày theo số trận esports. Ô càng đậm, ngày càng nhiều trận. Bấm một ô để mở lịch ngày đó.',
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
            'esports/{10}.json',
            'esports/{11}.json',
            'esports/{12}.json',
            'esports/{13}.json',
            'esports/{14}.json',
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
            'page' => 'lich-va-ty-so',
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
    'content' => 'fbb513b1fab0',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
