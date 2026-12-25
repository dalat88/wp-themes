<?php
defined('ABSPATH') || exit;

const S257_STORE = '285-thethao360';
const S257_SITE = array(
    'brand' => 'TheThao360',
    'color' => '#1b4332',
    'title' => 'Tin thể thao hôm nay: bóng đá trong lưới tổ ong',
    'desc' => 'Tin thể thao xếp thành lưới sáu cạnh: trận đáng kể nhất nằm giữa, mười lăm ô xung quanh là kết quả, trận sắp đá và video. Giờ Việt Nam, số liệu tự cập nhật.',
    'about' => 'TheThao360 xếp tin bóng đá vào lưới tổ ong để bạn nhìn một vòng là đủ chuyện trong ngày.',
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
        'modules/media',
        'modules/people',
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
        'stories' => array(
            'page' => 'tin-bong-da',
            'view' => 'stories',
        ),
        'centre' => array(
            'page' => 'truc-tiep-bong-da',
            'view' => 'centre',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'video' => array(
            'page' => 'video-bong-da',
            'view' => 'video',
        ),
        'best' => array(
            'page' => 'cau-thu-hay-nhat',
            'view' => 'best',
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
    'content' => 'fa4061a48008',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
