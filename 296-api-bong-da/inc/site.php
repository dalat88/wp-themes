<?php
defined('ABSPATH') || exit;

const S192_STORE = '296-api-bong-da';
const S192_SITE = array(
    'brand' => 'Cổng Cỏ',
    'color' => '#0a0a23',
    'title' => 'API bóng đá: đường dẫn, mẫu JSON và cách đọc | Cổng Cỏ',
    'desc' => 'Tài liệu API bóng đá bằng tiếng Việt: danh sách đường dẫn, mẫu JSON đọc từ nguồn, nghĩa từng trường, mã trạng thái trận và cách lưu đệm hợp lý.',
    'about' => 'Cổng Cỏ mô tả các tệp JSON mà chính trang này đang gọi để dựng lịch, tỷ số và bảng xếp hạng.',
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
        'modules/apidocs',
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
            'football/hot.json',
            'football/live.json',
        ),
    ),
    'views' => array(
        'api-docs' => array(
            'page' => 'tai-lieu-api',
        ),
        'schema' => array(
            'page' => 'cau-truc-dong-tran',
        ),
        'api-status' => array(
            'page' => 'tinh-trang-nguon',
        ),
        'live' => array(
            'page' => 'truc-tiep',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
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
    'content' => '2b39d4f6adcb',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
