<?php
defined('ABSPATH') || exit;

const S262_CHAMPIONS = array(
    'World Cup' => array(1, array(2022 => array('Argentina', 'Pháp'), 2018 => array('Pháp', 'Croatia'), 2014 => array('Đức', 'Argentina'), 2010 => array('Tây Ban Nha', 'Hà Lan'), 2006 => array('Ý', 'Pháp'), 2002 => array('Brazil', 'Đức'), 1998 => array('Pháp', 'Brazil'), 1994 => array('Brazil', 'Ý'), 1990 => array('Tây Đức', 'Argentina'), 1986 => array('Argentina', 'Tây Đức'), 1982 => array('Ý', 'Tây Đức'), 1978 => array('Argentina', 'Hà Lan'), 1974 => array('Tây Đức', 'Hà Lan'), 1970 => array('Brazil', 'Ý'), 1966 => array('Anh', 'Tây Đức'), 1962 => array('Brazil', 'Tiệp Khắc'), 1958 => array('Brazil', 'Thuỵ Điển'), 1954 => array('Tây Đức', 'Hungary'), 1950 => array('Uruguay', 'Brazil'), 1938 => array('Ý', 'Hungary'), 1934 => array('Ý', 'Tiệp Khắc'), 1930 => array('Uruguay', 'Argentina'))),
    'Euro' => array(4, array(2024 => array('Tây Ban Nha', 'Anh'), 2020 => array('Ý', 'Anh'), 2016 => array('Bồ Đào Nha', 'Pháp'), 2012 => array('Tây Ban Nha', 'Ý'), 2008 => array('Tây Ban Nha', 'Đức'), 2004 => array('Hy Lạp', 'Bồ Đào Nha'), 2000 => array('Pháp', 'Ý'), 1996 => array('Đức', 'Cộng hoà Séc'), 1992 => array('Đan Mạch', 'Đức'), 1988 => array('Hà Lan', 'Liên Xô'), 1984 => array('Pháp', 'Tây Ban Nha'), 1980 => array('Tây Đức', 'Bỉ'), 1976 => array('Tiệp Khắc', 'Tây Đức'), 1972 => array('Tây Đức', 'Liên Xô'), 1968 => array('Ý', 'Nam Tư'), 1964 => array('Tây Ban Nha', 'Liên Xô'), 1960 => array('Liên Xô', 'Nam Tư'))),
    'Cúp C1 châu Âu từ năm 2000' => array(2, array(2025 => array('Paris Saint-Germain', 'Inter'), 2024 => array('Real Madrid', 'Dortmund'), 2023 => array('Manchester City', 'Inter'), 2022 => array('Real Madrid', 'Liverpool'), 2021 => array('Chelsea', 'Manchester City'), 2020 => array('Bayern Munich', 'Paris Saint-Germain'), 2019 => array('Liverpool', 'Tottenham'), 2018 => array('Real Madrid', 'Liverpool'), 2017 => array('Real Madrid', 'Juventus'), 2016 => array('Real Madrid', 'Atlético Madrid'), 2015 => array('Barcelona', 'Juventus'), 2014 => array('Real Madrid', 'Atlético Madrid'), 2013 => array('Bayern Munich', 'Dortmund'), 2012 => array('Chelsea', 'Bayern Munich'), 2011 => array('Barcelona', 'Manchester United'), 2010 => array('Inter', 'Bayern Munich'), 2009 => array('Barcelona', 'Manchester United'), 2008 => array('Manchester United', 'Chelsea'), 2007 => array('AC Milan', 'Liverpool'), 2006 => array('Barcelona', 'Arsenal'), 2005 => array('Liverpool', 'AC Milan'), 2004 => array('Porto', 'Monaco'), 2003 => array('AC Milan', 'Juventus'), 2002 => array('Real Madrid', 'Leverkusen'), 2001 => array('Bayern Munich', 'Valencia'), 2000 => array('Real Madrid', 'Valencia'))),
);

function s262_final_now(int $league, int $season): array
{
    $last = array();
    foreach (s262_fb_league($league, $season)['items'] as $e) {
        $last = $e['state'] === 'ft' && $e['round'] === 'Chung kết' ? $e : $last;
    }
    if (!$last) {
        return array();
    }
    $won = $last['home']['win'] ? 'home' : 'away';
    return array($last[$won]['name'], $last[$won === 'home' ? 'away' : 'home']['name'], s262_event_score($last, '-') . ($last['note'] !== '' && str_starts_with($last['note'], 'Luân lưu') ? ', ' . mb_strtolower($last['note']) : ''));
}
