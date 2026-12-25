<?php
defined('ABSPATH') || exit;

const S170_STORE = '077-thong-ke-vietlott';
const S170_SITE = array(
    'brand' => 'Biểu Đồ Bóng',
    'color' => '#edf6f9',
    'title' => 'Thống kê Vietlott theo kỳ | Biểu Đồ Bóng',
    'desc' => 'Đọc số lần xuất hiện qua mực nước, so với vạch trung bình và xem khoảng vắng của từng số trong Power, Mega và Lotto.',
    'about' => 'Biểu Đồ Bóng đếm lại các kỳ Vietlott đã quay và vẽ thành mực nước. Số liệu mô tả quá khứ, không cho biết kỳ sau ra số nào, nên trang không đưa số gợi ý.',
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
        'vl-list' => array(
            'page' => 'vietlott-hom-nay',
        ),
        'vl-stats' => array(
            'page' => 'thong-ke-vietlott',
        ),
        'lot-schedule' => array(
            'page' => 'gio-quay',
        ),
        'power655' => array(
            'page' => 'ket-qua-power-6-55',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'power655',
            ),
        ),
        'mega645' => array(
            'page' => 'ket-qua-mega-6-45',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'mega645',
            ),
        ),
        'lotto535' => array(
            'page' => 'ket-qua-lotto-5-35',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'lotto535',
            ),
        ),
        'max3d' => array(
            'page' => 'ket-qua-max-3d',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'max3d',
            ),
        ),
        'max3dpro' => array(
            'page' => 'ket-qua-max-3d-pro',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'max3dpro',
            ),
        ),
        'keno' => array(
            'page' => 'ket-qua-keno',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'keno',
            ),
        ),
        'bingo18' => array(
            'page' => 'ket-qua-bingo18',
            'view' => 'vl-game',
            'args' => array(
                'game' => 'bingo18',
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
    'content' => '45abbe373f3e',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
