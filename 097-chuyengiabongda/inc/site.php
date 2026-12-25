<?php
defined('ABSPATH') || exit;

const S233_STORE = '097-chuyengiabongda';
const S233_SITE = array(
    'brand' => 'ChuyenGiaBongDa',
    'color' => '#153e5c',
    'title' => 'Bàn tròn nhận định bóng đá | ChuyenGiaBongDa',
    'desc' => 'So lập luận cho đội nhà, kết quả hòa và đội khách bằng dữ liệu đối đầu và phong độ.',
    'about' => 'ChuyenGiaBongDa xếp số liệu trước trận vào ba ghế: chủ nhà, hoà và khách. Không có người dẫn, không có tên chuyên gia.',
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
        'modules/video',
        'modules/stories',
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
        'tips' => array(
            'page' => 'nhan-dinh-bong-da',
            'view' => 'tips',
        ),
        'form' => array(
            'page' => 'phong-do',
            'view' => 'form',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
            'view' => 'h2h',
        ),
        'lineups' => array(
            'page' => 'doi-hinh',
            'view' => 'lineups',
        ),
        'scores' => array(
            'page' => 'du-doan-ti-so',
            'view' => 'scores',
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
                'focus' => 'preview',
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
    'content' => '92d0a04ba09b',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
