<?php
defined('ABSPATH') || exit;

const S183_STORE = '270-lck';
const S183_SITE = array(
    'brand' => 'Đấu Trường Hàn',
    'color' => '#f4f4f4',
    'title' => 'LCK 2026: kết quả, lịch và thành tích đội | Đấu Trường Hàn',
    'desc' => 'Kết quả LCK từ nhóm Legend, nhóm Rise, play-in tới chung kết tổng, lịch theo giờ Việt Nam và số loạt thắng của từng đội. Không có trận thì ghi rõ.',
    'about' => 'Một trang chỉ nói về LCK. Giữa hai mùa giải, chúng tôi giữ kết quả mùa cũ ở trang đầu cho tới khi lịch mới có thật.',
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
        'modules/esports',
        'modules/views-common',
        'modules/views-esports',
        'modules/look',
    ),
    'feeds' => array(
        'esports',
    ),
    'probe' => 'esports/{day}.json',
    'esports' => array(
        'game' => 'lol',
        'league' => array(
            'LCK',
        ),
        'back' => 180,
    ),
    'warm' => array(
        'feeds' => array(
            'esports/{-1}.json',
            'esports/{0}.json',
            'esports/{10}.json',
            'esports/{11}.json',
            'esports/{12}.json',
            'esports/{13}.json',
            'esports/{14}.json',
            'esports/{15}.json',
            'esports/{16}.json',
            'esports/{17}.json',
            'esports/{18}.json',
            'esports/{19}.json',
            'esports/{1}.json',
            'esports/{20}.json',
            'esports/{2}.json',
            'esports/{3}.json',
            'esports/{4}.json',
            'esports/{5}.json',
            'esports/{6}.json',
            'esports/{7}.json',
            'esports/{8}.json',
            'esports/{9}.json',
        ),
    ),
    'views' => array(
        'es-day' => array(
            'page' => 'lich-thi-dau',
        ),
        'es-results' => array(
            'page' => 'da-dau-xong',
        ),
        'es-leagues' => array(
            'page' => 'cac-giai',
        ),
        'es-teams' => array(
            'page' => 'thanh-tich-doi',
        ),
        'es-match' => array(
            'page' => 'tran',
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
    'content' => 'a4ddc0b24ccb',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
