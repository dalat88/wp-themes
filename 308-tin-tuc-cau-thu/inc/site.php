<?php
defined('ABSPATH') || exit;

const S149_STORE = '308-tin-tuc-cau-thu';
const S149_SITE = array(
    'brand' => 'Số Áo',
    'color' => '#0077b6',
    'title' => 'Tin tức cầu thủ: số áo, bàn thắng, đội hình | Số Áo',
    'desc' => 'Tin tức cầu thủ kể bằng con số sau lưng áo: ai được chấm điểm cao, ai dẫn đầu ghi bàn, đội hình ra sân và bài về vị trí, thể lực, hợp đồng, danh hiệu.',
    'about' => 'Số Áo viết về người mặc áo: họ đá ở đâu, làm được gì mỗi trận và sống bằng nghề này ra sao.',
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
        'modules/video',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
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
            'football/hot.json',
            'football/leagues.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            39,
            61,
            78,
            135,
            140,
        ),
    ),
    'views' => array(
        'scorers' => array(
            'page' => 'chan-sut',
        ),
        'lineups' => array(
            'page' => 'doi-hinh-ra-san',
        ),
        'video' => array(
            'page' => 'video-bong-da',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'results' => array(
            'page' => 'da-ket-thuc',
        ),
        'standings' => array(
            'page' => 'bxh',
        ),
        'league' => array(
            'page' => 'trang-giai',
        ),
        'match' => array(
            'page' => 'chi-tiet-tran',
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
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
    'content' => 'ac3db6fae7c8',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
