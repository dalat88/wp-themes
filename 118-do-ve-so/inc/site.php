<?php
defined('ABSPATH') || exit;

const S169_STORE = '118-do-ve-so';
const S169_SITE = array(
    'brand' => 'Tra Vé',
    'color' => '#006b3f',
    'title' => 'Tra Vé – Dò vé số theo đài và ngày quay',
    'desc' => 'Nhập dãy số trên vé và xem phần đuôi cần khớp cho mỗi hạng giải ở ba miền.',
    'about' => 'Tra Vé so dãy số bạn gõ với bảng kết quả của đài đã chọn. Số vé không được lưu lại. Trước khi đi lĩnh thưởng, hãy đối chiếu với bảng dò của đại lý hoặc công ty xổ số.',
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
        ),
    ),
    'views' => array(
        'lot-ticket' => array(
            'page' => 'tra-ve-so',
        ),
        'lot-day' => array(
            'page' => 'ket-qua-theo-ngay',
        ),
        'lot-province' => array(
            'page' => 'cac-dai',
        ),
        'lot-schedule' => array(
            'page' => 'lich-mo-thuong',
        ),
        'mien-nam' => array(
            'page' => 'xsmn',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mn',
            ),
        ),
        'mien-trung' => array(
            'page' => 'xsmt',
            'view' => 'lot-region',
            'args' => array(
                'region' => 'mt',
            ),
        ),
        'mien-bac' => array(
            'page' => 'xsmb',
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
    'content' => '90c7791c6768',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
