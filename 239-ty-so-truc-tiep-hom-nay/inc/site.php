<?php
defined('ABSPATH') || exit;

const S104_STORE = '239-ty-so-truc-tiep-hom-nay';
const S104_SITE = array(
    'brand' => 'Phút 90',
    'color' => '#14102b',
    'title' => 'Tỷ số trực tiếp hôm nay trên trục Phút 90',
    'desc' => 'Theo dõi từng sân từ lúc chờ bóng lăn qua mốc nghỉ giữa hiệp đến khi trận đấu khép lại.',
    'about' => 'Phút 90 đặt các trận trong ngày lên một trục thời gian, theo đúng phút nguồn dữ liệu đang báo.',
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
            'football/leagues.json',
            'football/live.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'bang-ty-so',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
        ),
        'results' => array(
            'page' => 'da-ket-thuc',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
        ),
        'leagues' => array(
            'page' => 'danh-sach-giai',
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
        'scorers' => array(
            'page' => 'chan-sut',
        ),
        'lineups' => array(
            'page' => 'doi-hinh',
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
    'content' => '4da6370a25b2',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
