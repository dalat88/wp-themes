<?php
defined('ABSPATH') || exit;

const S184_STORE = '044-lpl';
const S184_SITE = array(
    'brand' => 'Đấu Trường Hoa',
    'color' => '#b7092b',
    'title' => 'Đấu Trường Hoa | Lịch LPL và kết quả từng ván',
    'desc' => 'Tra chặng, nhánh và tỷ số từng loạt LPL. Xem lại trận đã kết thúc trong thời gian chờ lịch mới.',
    'about' => 'Đấu Trường Hoa theo một giải duy nhất là LPL, từ vòng nhóm Ascend, Nirvana tới suất dự giải thế giới.',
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
        'game' => 'lol',
        'league' => array(
            'LPL',
        ),
        'back' => 180,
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
            'esports/{15}.json',
            'esports/{16}.json',
            'esports/{17}.json',
            'esports/{18}.json',
            'esports/{19}.json',
            'esports/{1}.json',
            'esports/{20}.json',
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
    'content' => '3d7ee1b61bab',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
