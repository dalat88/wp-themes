<?php
defined('ABSPATH') || exit;

const S201_STORE = '301-goalscore';
const S201_SITE = array(
    'brand' => 'GoalScore',
    'color' => '#3b2417',
    'title' => 'GoalScore | Kết quả bóng đá và tỷ số hiệp một',
    'desc' => 'So hai trận cùng có đội dẫn 2–0 lúc nghỉ nhưng kết thúc khác nhau.',
    'about' => 'GoalScore chép tỷ số bóng đá lên một tấm bảng duy nhất, mỗi giải một mục, mỗi trận một dòng. Số liệu đọc từ api.383.im.',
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
        'modules/names',
        'modules/price',
        'modules/football',
        'modules/odds',
        'modules/match-page',
        'modules/team',
        'modules/video',
        'modules/stories',
        'modules/media',
        'modules/views-common',
        'modules/views-football',
        'modules/views-odds',
        'modules/look',
        'modules/news',
    ),
    'feeds' => array(
        'football',
        'market',
        'video',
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
            'football/leagues.json',
            'football/odds/{0}.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'live' => array(
            'page' => 'livescore',
            'view' => 'live',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
        ),
        'odds' => array(
            'page' => 'ty-le-keo',
            'view' => 'odds',
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'live',
            ),
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
            'view' => 'team',
        ),
        'league' => array(
            'page' => 'giai-dau',
            'view' => 'league',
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
    'content' => '51ad7e40fee2',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
