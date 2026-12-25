<?php
defined('ABSPATH') || exit;

const S295_STORE = '127-bongdadongnama';
const S295_SITE = array(
    'brand' => 'BongDaDongNamA',
    'color' => '#007c89',
    'title' => 'Bóng đá Đông Nam Á theo quốc gia và giải | BongDaDongNamA',
    'desc' => 'Từ mười một nước trên trang đầu, tra lịch câu lạc bộ, kết quả quốc nội và hành trình đội tuyển ở ASEAN Cup.',
    'about' => 'BongDaDongNamA gom lịch, kết quả và bảng xếp hạng của bóng đá mười một nước Đông Nam Á.',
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
        'modules/names',
        'modules/football',
        'modules/match-page',
        'modules/team',
        'modules/pool',
        'modules/video',
        'modules/stories',
        'modules/media',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
        'modules/news',
    ),
    'feeds' => array(
        'football',
        'video',
    ),
    'probe' => 'football/hot.json',
    'top_leagues' => array(
        340,
        296,
        274,
        278,
        24,
        1129,
    ),
    'pool' => array(
        'leagues' => array(
            24,
            1129,
            908,
            928,
            911,
            1189,
            340,
            296,
            274,
            278,
            368,
        ),
        'match' => '\\b(việt nam|thái lan|indonesia|malaysia|singapore|philippines|myanmar|campuchia|lào|brunei|timor)\\b',
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/340.json',
        ),
    ),
    'views' => array(
        'pool-next' => array(
            'page' => 'lich-thi-dau',
            'view' => 'pool-next',
        ),
        'pool-done' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'pool-done',
        ),
        'pool-tables' => array(
            'page' => 'bang-xep-hang',
            'view' => 'pool-tables',
            'args' => array(
                'leagues' => array(
                    24,
                    1129,
                    340,
                    296,
                    274,
                    278,
                ),
            ),
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'live',
            ),
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
            'view' => 'team',
        ),
        'league' => array(
            'page' => 'giai-dau',
            'view' => 'league',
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
    'content' => 'e3628fdfde76',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
