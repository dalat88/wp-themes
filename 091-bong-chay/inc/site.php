<?php
defined('ABSPATH') || exit;

const S178_STORE = '091-bong-chay';
const S178_SITE = array(
    'brand' => 'Gò Ném',
    'color' => '#bf0603',
    'title' => 'Bóng chày hôm nay và điểm từng hiệp | Gò Ném',
    'desc' => 'Xem bảng điểm theo giờ Việt Nam, tìm hiệp đổi đội dẫn trước và đối chiếu kết quả gần đây.',
    'about' => 'Gò Ném chép lại mỗi trận bóng chày thành một dòng chín hiệp, kiểu bảng điểm in trên báo giấy ngày trước.',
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
        'modules/sports',
        'modules/views-common',
        'modules/views-sports',
        'modules/look',
    ),
    'feeds' => array(
        'sports',
    ),
    'probe' => 'sports/{day}.json',
    'sports' => array(
        'baseball',
    ),
    'warm' => array(
        'feeds' => array(
            'sports/{-1}.json',
            'sports/{0}.json',
            'sports/{1}.json',
        ),
    ),
    'views' => array(
        'sport-day' => array(
            'page' => 'bang-dau-hom-nay',
            'view' => 'sport-day',
            'args' => array(
                'sports' => array(
                    'baseball',
                ),
            ),
        ),
        'sport-done' => array(
            'page' => 'ket-qua',
            'view' => 'sport-day',
            'args' => array(
                'state' => 'ft',
                'sports' => array(
                    'baseball',
                ),
            ),
        ),
        'sport-stats' => array(
            'page' => 'so-lieu',
            'view' => 'sport-stats',
            'args' => array(
                'sports' => array(
                    'baseball',
                ),
            ),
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
    'content' => 'e286f281f609',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
