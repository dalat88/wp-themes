<?php
defined('ABSPATH') || exit;

const S198_STORE = '180-ket-qua-the-thao';
const S198_SITE = array(
    'brand' => 'Bảng Vàng Thể Thao',
    'color' => '#003566',
    'title' => 'Bảng Vàng Thể Thao | Kết quả các môn theo ngày',
    'desc' => 'Tra kết quả theo môn, đối chiếu nhãn đội khách và xem những môn có nhiều trận vừa kết thúc trên Bảng Vàng Thể Thao.',
    'about' => 'Bảng Vàng Thể Thao chỉ ghi trận đã có tỷ số cuối, đội thắng đứng hàng trên, đội thua hàng dưới, dù đá sân nhà hay sân khách.',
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
        'modules/sports',
        'modules/esports',
        'modules/views-common',
        'modules/views-football',
        'modules/views-sports',
        'modules/views-esports',
        'modules/look',
    ),
    'feeds' => array(
        'football',
        'sports',
        'esports',
    ),
    'probe' => 'football/hot.json',
    'sports' => array(
        'football',
        'basketball',
        'volleyball',
        'baseball',
        'hockey',
        'handball',
        'nfl',
        'rugby',
        'afl',
    ),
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
            'sports/{-1}.json',
            'sports/{0}.json',
        ),
    ),
    'views' => array(
        'sport-day' => array(
            'page' => 'lich-va-ty-so',
            'view' => 'sport-day',
            'args' => array(
                'sports' => array(
                    'football',
                    'basketball',
                    'volleyball',
                    'baseball',
                    'hockey',
                    'handball',
                    'nfl',
                    'rugby',
                    'afl',
                ),
            ),
        ),
        'sport-done' => array(
            'page' => 'ket-qua',
            'view' => 'sport-day',
            'args' => array(
                'state' => 'ft',
                'sports' => array(
                    'football',
                    'basketball',
                    'volleyball',
                    'baseball',
                    'hockey',
                    'handball',
                    'nfl',
                    'rugby',
                    'afl',
                ),
            ),
        ),
        'sport-stats' => array(
            'page' => 'so-lieu',
            'view' => 'sport-stats',
            'args' => array(
                'sports' => array(
                    'football',
                    'basketball',
                    'volleyball',
                    'baseball',
                    'hockey',
                    'handball',
                    'nfl',
                    'rugby',
                    'afl',
                ),
            ),
        ),
        'esports' => array(
            'page' => 'the-thao-dien-tu',
            'view' => 'es-day',
        ),
        'es-match' => array(
            'page' => 'tran-esports',
        ),
        'standings' => array(
            'page' => 'thu-hang',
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
    'content' => 'afcd9f524dd4',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
