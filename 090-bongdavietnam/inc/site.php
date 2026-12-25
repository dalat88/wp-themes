<?php
defined('ABSPATH') || exit;

const S291_STORE = '090-bongdavietnam';
const S291_SITE = array(
    'brand' => 'BongDaVietNam',
    'color' => '#c62828',
    'title' => 'Bóng đá Việt Nam trên bản đồ các đội | BongDaVietNam',
    'desc' => 'Xem vị trí đội bóng, khoảng cách giữa các đội và lịch thi đấu từ V-League 1 tới Hạng Nhất.',
    'about' => 'BongDaVietNam đặt đội bóng lên bản đồ rồi gom lịch và kết quả theo miền. Giờ đá là giờ Việt Nam.',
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
        'modules/pool',
        'modules/video',
        'modules/stories',
        'modules/media',
        'modules/people',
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
        'teams' => array(
            'page' => 'doi-bong',
            'view' => 'teams',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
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
    'content' => '3a70736174bd',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
