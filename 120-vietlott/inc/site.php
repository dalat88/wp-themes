<?php
defined('ABSPATH') || exit;

const S160_STORE = '120-vietlott';
const S160_SITE = array(
    'brand' => 'Bóng Số',
    'color' => '#e5383b',
    'title' => 'Bóng Số – Kết quả Vietlott theo mã kỳ',
    'desc' => 'Chọn một trong bảy loại vé và phân biệt giờ trên quả bóng với mã kỳ đã có kết quả.',
    'about' => 'Bóng Số theo dõi bảy loại vé Vietlott: kỳ mới quay, jackpot của kỳ đó và cơ cấu giải, phân biệt bằng màu bóng. Trang lịch mở thưởng có thêm xổ số kiến thiết ba miền.',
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
            'page' => 'ket-qua-vietlott',
        ),
        'vl-stats' => array(
            'page' => 'thong-ke-vietlott',
        ),
        'lot-schedule' => array(
            'page' => 'lich-mo-thuong',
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
    'content' => '486aa6432ae6',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
