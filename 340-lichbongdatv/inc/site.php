<?php
defined('ABSPATH') || exit;

const S219_STORE = '340-lichbongdatv';
const S219_SITE = array(
    'brand' => 'LichBongDaTV',
    'color' => '#d7263d',
    'title' => 'Lịch bóng đá theo giờ Việt Nam | LichBongDaTV',
    'desc' => 'Khoanh trận trong tuần, tìm giờ bóng lăn và kiểm tra nơi phát trước khi hẹn xem.',
    'about' => 'LichBongDaTV xếp giờ bóng lăn của cả tuần thành một tờ chương trình, khung tối từ 18 giờ tới nửa đêm in đậm nhất.',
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
        'modules/price',
        'modules/football',
        'modules/odds',
        'modules/match-page',
        'modules/team',
        'modules/pool',
        'modules/video',
        'modules/stories',
        'modules/media',
        'modules/views-common',
        'modules/views-football',
        'modules/views-odds',
        'modules/look',
        'modules/news',
    ),
    'feeds' => array(
        'football',
        'market',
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
            'football/odds/{0}.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'air' => array(
            'page' => 'lich-phat-song',
            'view' => 'air',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
        ),
        'centre' => array(
            'page' => 'truc-tiep-bong-da',
            'view' => 'centre',
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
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
    'content' => '32832b03bf82',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
