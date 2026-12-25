<?php
defined('ABSPATH') || exit;

const S118_STORE = '152-lich-thi-dau-serie-a';
const S118_SITE = array(
    'brand' => 'Phố Serie A',
    'color' => '#0f5132',
    'title' => 'Lịch thi đấu Serie A theo giờ Việt Nam | Phố Serie A',
    'desc' => 'Chọn đêm xem bóng đá Ý theo ngày trên điện thoại và tìm lịch tiếp theo của đội bạn theo dõi.',
    'about' => 'Phố Serie A dàn lịch bóng đá Ý như một trang báo: chữ trước, hình sau. Giờ đá là giờ Việt Nam, tên sân giữ nguyên tiếng Ý.',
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
        'modules/video',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
    ),
    'feeds' => array(
        'football',
        'video',
    ),
    'probe' => 'football/hot.json',
    'top_leagues' => array(
        135,
        137,
        2,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/135.json',
        ),
        'leagues' => array(
            135,
        ),
    ),
    'views' => array(
        'rounds' => array(
            'page' => 'cac-vong-dau',
            'view' => 'rounds',
            'args' => array(
                'league' => 135,
            ),
        ),
        'league' => array(
            'page' => 'tong-quan-giai',
            'view' => 'league',
            'args' => array(
                'league' => 135,
            ),
        ),
        'standings' => array(
            'page' => 'thu-hang',
            'args' => array(
                'league' => 135,
            ),
        ),
        'scorers' => array(
            'page' => 'ghi-ban',
            'args' => array(
                'league' => 135,
            ),
        ),
        'stats' => array(
            'page' => 'so-lieu',
            'args' => array(
                'league' => 135,
            ),
        ),
        'form' => array(
            'page' => 'phong-do',
            'args' => array(
                'league' => 135,
            ),
        ),
        'team' => array(
            'page' => 'doi',
        ),
        'match' => array(
            'page' => 'tran',
        ),
        'video' => array(
            'page' => 'xem-video',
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
    'content' => '189a16285ddf',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
