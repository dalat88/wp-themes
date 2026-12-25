<?php
defined('ABSPATH') || exit;

const S256_STORE = '329-tinbongdaviet';
const S256_SITE = array(
    'brand' => 'TinBongDaViet',
    'color' => '#d81e1e',
    'title' => 'Tin bóng đá Việt Nam: đội tuyển, V-League, hạng Nhất',
    'desc' => 'Tin bóng đá Việt Nam dựng thành tranh cổ động: kết quả đội tuyển và V-League, lịch bảy ngày tới theo giờ Việt Nam, bảng xếp hạng, danh sách ghi bàn, video.',
    'about' => 'TinBongDaViet in kết quả bóng đá trong nước thành từng tấm tranh lớn, dễ đọc từ xa như pa nô đầu phố.',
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
        340,
        637,
        341,
    ),
    'pool' => array(
        'leagues' => array(
            340,
            637,
            341,
            831,
            24,
            1129,
            908,
            928,
            911,
            1189,
        ),
        'match' => 'vi(ệ|e)t ?nam',
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/odds/{0}.json',
            'football/standings/340.json',
        ),
    ),
    'views' => array(
        'pool-next' => array(
            'page' => 'lich-thi-dau',
            'view' => 'pool-next',
        ),
        'pool-done' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'pool-done',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'stories' => array(
            'page' => 'tin-bong-da',
            'view' => 'stories',
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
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
    'content' => '718dca20e9ee',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
