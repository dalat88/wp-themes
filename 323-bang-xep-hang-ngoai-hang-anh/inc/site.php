<?php
defined('ABSPATH') || exit;

const S122_STORE = '323-bang-xep-hang-ngoai-hang-anh';
const S122_SITE = array(
    'brand' => 'Hai Mươi Đội',
    'color' => '#1e0a2e',
    'title' => 'Hai Mươi Đội: bảng xếp hạng Ngoại hạng Anh',
    'desc' => 'Bảng xếp hạng Ngoại hạng Anh gói trong một màn hình: hai mươi tầng, mỗi tầng một đội, chấm màu chỉ suất châu Âu và suất xuống hạng, kèm lịch vòng này.',
    'about' => 'Hai Mươi Đội chỉ theo một giải là Ngoại hạng Anh. Cả bảng nằm gọn trong một màn hình, bấm số tầng để xem đội đang ở đó.',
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
        40,
        2,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/39.json',
        ),
        'leagues' => array(
            39,
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'vong-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 39,
            ),
        ),
        'league' => array(
            'page' => 'tong-quan-giai',
            'view' => 'league',
            'args' => array(
                'league' => 39,
            ),
        ),
        'standings' => array(
            'page' => 'thu-hang',
            'args' => array(
                'league' => 39,
            ),
        ),
        'scorers' => array(
            'page' => 'chan-sut',
            'args' => array(
                'league' => 39,
            ),
        ),
        'stats' => array(
            'page' => 'con-so',
            'args' => array(
                'league' => 39,
            ),
        ),
        'form' => array(
            'page' => 'phong-do',
            'args' => array(
                'league' => 39,
            ),
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
        ),
        'match' => array(
            'page' => 'chi-tiet-tran',
        ),
        'live' => array(
            'page' => 'truc-tiep',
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
    'content' => 'dd2e9cd3730c',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
