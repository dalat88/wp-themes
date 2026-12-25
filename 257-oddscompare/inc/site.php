<?php
defined('ABSPATH') || exit;

const S229_STORE = '257-oddscompare';
const S229_SITE = array(
    'brand' => 'OddsCompare',
    'color' => '#35246b',
    'title' => 'So sánh tỷ lệ kèo giữa các nguồn hôm nay',
    'desc' => 'So sánh tỷ lệ kèo của từng trận giữa nhiều nguồn giá đặt cạnh nhau. Ô cao nhất được khoanh lại, kèm giá lúc mở bảng và giá hiện tại.',
    'about' => 'OddsCompare đặt hai con số cạnh nhau để thấy chỗ lệch: nguồn này với nguồn kia, lúc mở với bây giờ. Chúng tôi không nhận cược.',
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
        'odds-compare' => array(
            'page' => 'so-sanh-ty-le',
            'view' => 'odds-compare',
        ),
        'odds-moves' => array(
            'page' => 'bien-dong-ty-le',
            'view' => 'odds-moves',
        ),
        'odds' => array(
            'page' => 'ty-le-keo',
            'view' => 'odds',
        ),
        'odds-live' => array(
            'page' => 'keo-live',
            'view' => 'odds-live',
        ),
        'predict' => array(
            'page' => 'du-doan-bong-da',
            'view' => 'predict',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'odds',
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
    'content' => 'ddf008f6cb0d',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
