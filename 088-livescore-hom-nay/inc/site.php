<?php
defined('ABSPATH') || exit;

const S105_STORE = '088-livescore-hom-nay';
const S105_SITE = array(
    'brand' => 'Sân Hôm Nay',
    'color' => '#4338ca',
    'title' => 'Livescore hôm nay theo giờ Việt Nam | Sân Hôm Nay',
    'desc' => 'Xem sân nào còn thi đấu, tra lại trận qua nửa đêm và kiểm tra kết quả theo ngày khai cuộc.',
    'about' => 'Sân Hôm Nay gom trận đấu trong ngày thành từng ô theo giải để bạn tìm đúng góc mình cần.',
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
        'modules/football',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
    ),
    'feeds' => array(
        'football',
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
            'football/live.json',
            'football/odds/{0}.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'ty-so-truc-tuyen',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'standings' => array(
            'page' => 'bxh',
        ),
        'leagues' => array(
            'page' => 'giai-dau',
        ),
        'league' => array(
            'page' => 'giai',
        ),
        'match' => array(
            'page' => 'tran-dau',
        ),
        'team' => array(
            'page' => 'doi-bong',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
        ),
        'predict' => array(
            'page' => 'xac-suat',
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
    'content' => '96396008f84b',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
