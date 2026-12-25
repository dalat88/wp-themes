<?php
defined('ABSPATH') || exit;

const S135_STORE = '019-du-doan-ty-so';
const S135_SITE = array(
    'brand' => 'Ma Trận Tỷ Số',
    'color' => '#0d0d0f',
    'title' => 'Dự đoán tỷ số bóng đá | Ma Trận Tỷ Số',
    'desc' => 'Đọc lưới tỷ số từ 0 đến 4 bàn mỗi đội, đối chiếu phần trăm quy đổi từ giá với tần suất các tỷ số đã xảy ra trong mùa.',
    'about' => 'Ma Trận Tỷ Số xếp mọi khả năng từ 0-0 tới 4-4 lên một lưới ô. Ô sáng là tỷ số có xác suất cao, không phải lời khẳng định.',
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
            'football/fixtures/{1}.json',
            'football/fixtures/{2}.json',
            'football/fixtures/{3}.json',
            'football/leagues.json',
            'football/odds/{0}.json',
            'football/odds/{1}.json',
            'football/odds/{2}.json',
            'football/odds/{3}.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/39.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            39,
            78,
            135,
            140,
        ),
    ),
    'views' => array(
        'predict' => array(
            'page' => 'xac-suat',
        ),
        'odds' => array(
            'page' => 'bang-gia-1x2',
        ),
        'stats' => array(
            'page' => 'thong-ke',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'fixtures' => array(
            'page' => 'lich-da-bong',
        ),
        'standings' => array(
            'page' => 'bang-diem',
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
        'lien-he' => array(
            'view' => 'contact',
            'page' => 'lien-he',
        ),
        'nguon-du-lieu' => array(
            'view' => 'source',
            'page' => 'nguon-du-lieu',
        ),
    ),
    'content' => '2a48a521d239',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
