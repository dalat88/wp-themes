<?php
defined('ABSPATH') || exit;

const S167_STORE = '241-ket-qua-vietlott';
const S167_SITE = array(
    'brand' => 'Bảy Loại Vé',
    'color' => '#f9f7f3',
    'title' => 'Bảy Loại Vé | Tra kết quả Vietlott theo mã kỳ',
    'desc' => 'Đối chiếu bảy trò theo ngày quay, đọc đúng ô đặc biệt và xem thời gian tới kỳ kế tiếp.',
    'about' => 'Bảy Loại Vé giữ kết quả mỗi trò Vietlott trong một ngăn riêng, kèm mã kỳ và ngày quay. Trang chỉ để tra cứu, không bán vé và không nhận tiền.',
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
            'page' => 'tan-suat-vietlott',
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
    'content' => 'd4f357e33cd2',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
