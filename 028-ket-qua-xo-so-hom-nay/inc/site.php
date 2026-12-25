<?php
defined('ABSPATH') || exit;

const S152_STORE = '028-ket-qua-xo-so-hom-nay';
const S152_SITE = array(
    'brand' => 'Chiều Quay Số',
    'color' => '#0a4d8c',
    'title' => 'Chiều Quay Số | Kết quả xổ số hôm nay theo miền và đài',
    'desc' => 'Xem trạng thái ba miền, chọn đúng cột đài và tìm kỳ đã qua theo ngày in trên vé.',
    'about' => 'Chiều Quay Số xếp ba buổi quay trong ngày như ba ga trên một tuyến, để bạn biết ga nào đã qua, ga nào đang dừng.',
    'load' => array(
        'helpers',
        'api',
        'setup',
        'assets',
        'cache',
        'routes',
        'seo',
        'modules/states',
        'modules/kit',
        'modules/posts',
        'modules/contact',
        'modules/lottery',
        'modules/views-common',
        'modules/views-lottery',
        'modules/look',
    ),
    'feeds' => array(
        'lottery',
    ),
    'probe' => 'lottery/live.json',
    'warm' => array(
        'feeds' => array(
            'lottery/live.json',
            'lottery/region/mb.json',
            'lottery/region/mn.json',
            'lottery/region/mt.json',
            'lottery/vietlott/bingo18.json',
            'lottery/vietlott/keno.json',
            'lottery/vietlott/lotto535.json',
            'lottery/vietlott/max3d.json',
            'lottery/vietlott/max3dpro.json',
            'lottery/vietlott/mega645.json',
            'lottery/vietlott/power655.json',
        ),
    ),
    'views' => array(
        'lot-day' => array(
            'page' => 'xo-so-hom-nay',
        ),
        'lot-ticket' => array(
            'page' => 'kiem-tra-ve',
        ),
        'lot-province' => array(
            'page' => 'dai-xo-so',
        ),
        'lot-schedule' => array(
            'page' => 'gio-quay',
        ),
        'vl-list' => array(
            'page' => 'vietlott-hom-nay',
        ),
        'mien-nam' => array(
            'page' => 'ket-qua-mien-nam',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mn',
            ),
        ),
        'mien-trung' => array(
            'page' => 'ket-qua-mien-trung',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mt',
            ),
        ),
        'mien-bac' => array(
            'page' => 'ket-qua-mien-bac',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mb',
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
    'content' => '6a0a8d200383',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
