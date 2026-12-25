<?php
defined('ABSPATH') || exit;

const S196_STORE = '093-du-lieu-tran-dau';
const S196_SITE = array(
    'brand' => 'Hộp Trận',
    'color' => '#1e1e2e',
    'title' => 'Dữ liệu trận đấu từ mã giải đến tỷ số | Hộp Trận',
    'desc' => 'Tìm mã trận, đọc vị trí các trường trong dòng JSON và đối chiếu với lịch theo giờ Việt Nam.',
    'about' => 'Hộp Trận bày từng trường trong bản ghi bóng đá cạnh giá trị thật vừa đọc được, để người viết mã và người xem bóng hiểu cùng một dòng.',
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
        ),
    ),
    'views' => array(
        'api-docs' => array(
            'page' => 'duong-dan-du-lieu',
        ),
        'schema' => array(
            'page' => 'cau-truc-dong-tran',
        ),
        'api-status' => array(
            'page' => 'tinh-trang-nguon',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
        ),
        'lineups' => array(
            'page' => 'doi-hinh',
        ),
        'league' => array(
            'page' => 'xem-giai',
        ),
        'match' => array(
            'page' => 'tran',
        ),
        'team' => array(
            'page' => 'doi',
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
    'content' => '8f452b549fda',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
