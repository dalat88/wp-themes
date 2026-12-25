<?php
defined('ABSPATH') || exit;

const S298_STORE = '167-kienthucbongda';
const S298_SITE = array(
    'brand' => 'KienThucBongDa',
    'color' => '#1f4e3d',
    'title' => 'KienThucBongDa | Tra thuật ngữ, luật và sơ đồ bóng đá',
    'desc' => 'Mở ngăn theo chữ cái hoặc tìm từ vừa nghe trong lúc xem trận đấu.',
    'about' => 'KienThucBongDa là tủ tra cứu thuật ngữ, luật, sơ đồ và lịch sử vô địch của bóng đá.',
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
        'modules/video',
        'modules/stories',
        'modules/knowledge',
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
        39,
        2,
        140,
        135,
        78,
        61,
        3,
        340,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'terms' => array(
            'page' => 'thuat-ngu-bong-da',
            'view' => 'terms',
        ),
        'laws' => array(
            'page' => 'luat-bong-da',
            'view' => 'laws',
        ),
        'shapes' => array(
            'page' => 'so-do-chien-thuat',
            'view' => 'shapes',
        ),
        'champions' => array(
            'page' => 'lich-su-vo-dich',
            'view' => 'champions',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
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
    'content' => '6a701a6ac639',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
