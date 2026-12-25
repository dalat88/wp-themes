<?php
defined('ABSPATH') || exit;

const S300_STORE = '246-lichsubongda';
const S300_SITE = array(
    'brand' => 'LichSuBongDa',
    'color' => '#3e2723',
    'title' => 'LichSuBongDa | Tra lịch sử vô địch theo đội và năm',
    'desc' => 'Đếm khoảng cách giữa các danh hiệu World Cup và xem Cúp C1 từ năm 2000.',
    'about' => 'LichSuBongDa là cuộn niên biểu ghi các nhà vô địch từ năm 1930, kèm kỷ lục và kết quả của mùa đang đá.',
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
        'modules/people',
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
        1,
        4,
        2,
        39,
        140,
        135,
        78,
        61,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/1.json',
        ),
    ),
    'views' => array(
        'champions' => array(
            'page' => 'lich-su-vo-dich',
            'view' => 'champions',
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
        ),
        'laws' => array(
            'page' => 'luat-bong-da',
            'view' => 'laws',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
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
    'content' => '44a86aa376ff',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
