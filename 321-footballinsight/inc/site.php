<?php
defined('ABSPATH') || exit;

const S240_STORE = '321-footballinsight';
const S240_SITE = array(
    'brand' => 'FootballInsight',
    'color' => '#0b4f6c',
    'title' => 'Phân tích bóng đá: báo cáo số liệu từng giải',
    'desc' => 'Phân tích bóng đá bằng hình và bảng có đánh số: so bàn thắng giữa các giải, bàn ghi và bàn thủng của từng đội, đội nào đang lên hay xuống.',
    'about' => 'Báo cáo số liệu bóng đá cập nhật theo từng vòng đấu, có hình, bảng và ghi chú cách tính.',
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
        'modules/people',
        'modules/knowledge',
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
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
        ),
        'shapes' => array(
            'page' => 'so-do-chien-thuat',
            'view' => 'shapes',
        ),
        'best' => array(
            'page' => 'cau-thu-hay-nhat',
            'view' => 'best',
        ),
        'tips' => array(
            'page' => 'phan-tich-tran-dau',
            'view' => 'tips',
        ),
        'records' => array(
            'page' => 'ky-luc-mua-giai',
            'view' => 'records',
        ),
        'form' => array(
            'page' => 'phong-do',
            'view' => 'form',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'stats',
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
    'content' => 'd968c844562b',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
