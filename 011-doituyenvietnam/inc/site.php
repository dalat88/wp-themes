<?php
defined('ABSPATH') || exit;

const S292_STORE = '011-doituyenvietnam';
const S292_SITE = array(
    'brand' => 'DoiTuyenVietNam',
    'color' => '#8b0f14',
    'title' => 'Đội tuyển Việt Nam | Lịch, kết quả và đội hình gần nhất',
    'desc' => 'Theo dõi đội tuyển Việt Nam qua từng trận, xem đội hình đã ra sân và tra riêng thành tích giao hữu, ASEAN Cup cùng bảng đấu châu Á.',
    'about' => 'DoiTuyenVietNam ghi lại mọi trận của đội tuyển quốc gia nam mà nguồn dữ liệu có: giao hữu, giải Đông Nam Á và cúp châu Á.',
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
        'modules/club',
        'modules/pool',
        'modules/video',
        'modules/stories',
        'modules/media',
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
        7,
        24,
        340,
    ),
    'club' => array(
        'id' => 1542,
        'name' => 'Việt Nam',
        'leagues' => array(
            array(
                7,
                2027,
            ),
            array(
                24,
                2025,
            ),
            array(
                10,
                2026,
            ),
        ),
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/7.json',
        ),
    ),
    'views' => array(
        'club-next' => array(
            'page' => 'lich-thi-dau',
            'view' => 'club-next',
        ),
        'club-done' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'club-done',
        ),
        'club-table' => array(
            'page' => 'bang-xep-hang',
            'view' => 'club-table',
        ),
        'club-squad' => array(
            'page' => 'doi-hinh',
            'view' => 'club-squad',
        ),
        'club-stats' => array(
            'page' => 'thong-ke',
            'view' => 'club-stats',
        ),
        'club-clips' => array(
            'page' => 'video-bong-da',
            'view' => 'club-clips',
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
    'content' => 'c2a706650545',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
