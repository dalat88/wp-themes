<?php
defined('ABSPATH') || exit;

const S182_STORE = '223-lien-minh-huyen-thoai';
const S182_SITE = array(
    'brand' => 'Ba Đường',
    'color' => '#0a1a1f',
    'title' => 'Lịch LMHT và kết quả từng loạt | Ba Đường',
    'desc' => 'Tra đối thủ, tên nhánh và tỷ số từng loạt Liên Minh Huyền Thoại, từ trận đầu chặng đến chung kết.',
    'about' => 'Ba Đường ghi lại các loạt đấu Liên Minh Huyền Thoại từ giải khu vực tới giải thế giới, xếp theo ba luồng trên, giữa, dưới.',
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
        'back' => 120,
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
            'page' => 'cac-tran',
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
    'content' => '56d06165d200',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
