<?php
defined('ABSPATH') || exit;

const S180_STORE = '205-dua-xe-f1';
const S180_SITE = array(
    'brand' => 'Vạch Xuất Phát',
    'color' => '#ff1e00',
    'title' => 'Vạch Xuất Phát | Tự tính điểm tay đua F1 qua sáu chặng',
    'desc' => 'Nhập hạng cuộc đua chính và lượt nước rút để thử các phương án tính điểm. Lịch và kết quả chặng F1 hiện còn thiếu nguồn.',
    'about' => 'Vạch Xuất Phát giúp bạn tự cộng điểm tay đua, hiểu cờ hiệu và theo kịp một cuối tuần F1 từ buổi chạy thử tới lúc phất cờ ca rô.',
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
        'modules/tools',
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
        'basketball',
        'formula-1',
        'handball',
        'hockey',
        'nfl',
        'volleyball',
    ),
    'warm' => array(
        'feeds' => array(
            'sports/{-1}.json',
            'sports/{0}.json',
            'sports/{1}.json',
        ),
    ),
    'views' => array(
        'wait' => array(
            'page' => 'lich-va-ty-so',
            'view' => 'sport-wait',
            'args' => array(
                'sport' => 'formula-1',
            ),
        ),
        'tool' => array(
            'page' => 'tinh-diem-f1',
            'view' => 'tool',
            'args' => array(
                'tool' => 'f1',
            ),
        ),
        'sport-day' => array(
            'page' => 'cac-mon-khac',
            'view' => 'sport-day',
            'args' => array(
                'sports' => array(
                    'basketball',
                    'volleyball',
                    'baseball',
                    'hockey',
                    'handball',
                    'nfl',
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
    'content' => '573428999a92',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
