<?php
defined('ABSPATH') || exit;

const S294_STORE = '076-vleaguenews';
const S294_SITE = array(
    'brand' => 'VLeagueNews',
    'color' => '#2e6b34',
    'title' => 'Tin V-League theo giờ bóng lăn | VLeagueNews',
    'desc' => 'Tra tin theo ngày đá, xem lại từng vòng và so phong độ sân nhà, sân khách của các câu lạc bộ Việt Nam.',
    'about' => 'VLeagueNews báo tin V-League theo giờ bóng lăn, kèm lịch vòng đấu và bảng điểm.',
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
        'modules/football',
        'modules/match-page',
        'modules/team',
        'modules/video',
        'modules/stories',
        'modules/media',
        'modules/people',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
        'modules/news',
    ),
    'feeds' => array(
        'football',
        'video',
    ),
    'probe' => 'football/hot.json',
    'top_leagues' => array(
        340,
        637,
        341,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/340.json',
        ),
    ),
    'views' => array(
        'stories' => array(
            'page' => 'tin-v-league',
            'view' => 'stories',
            'args' => array(
                'leagues' => array(
                    340,
                    637,
                    341,
                    831,
                ),
            ),
        ),
        'rounds' => array(
            'page' => 'lich-v-league',
            'view' => 'rounds',
            'args' => array(
                'league' => 340,
            ),
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
            'view' => 'standings',
            'args' => array(
                'league' => 340,
            ),
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
            'args' => array(
                'league' => 340,
            ),
        ),
        'teams' => array(
            'page' => 'doi-bong',
            'view' => 'teams',
            'args' => array(
                'league' => 340,
            ),
        ),
        'form' => array(
            'page' => 'phong-do',
            'view' => 'form',
            'args' => array(
                'league' => 340,
            ),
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
    'content' => 'd9e6f1ba001e',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
