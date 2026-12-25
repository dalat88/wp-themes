<?php
defined('ABSPATH') || exit;

S300_Feed::many(array_merge(s300_rolls_ready(), array(s300_fb_path('fixtures', s300_day(-1)))));
$rolls = s300_rolls();
$world = $rolls['World Cup'];
$miles = array();
foreach (array('World Cup' => 'world', 'Euro' => 'euro') as $cup => $kind) {
    foreach ($rolls[$cup] as $year => $row) {
        $miles[$year] = array($cup, $kind, $row);
    }
}
ksort($miles);
$year = array_key_last($world);
[$first, $second, $score] = $world[$year];
$jumps = array_intersect(array(1930, 1950, 1960, 1970, 1980, 1990, 2000, 2010, 2020), array_keys($miles));
$path = array_values(array_filter(s300_fb_league(1, 2026)['items'], fn ($e) => $e['state'] === 'ft'));
usort($path, fn ($a, $b) => $b['ts'] <=> $a['ts']);
$path = array_slice($path, 0, 8);
$boots = array_slice(s300_rows(array('id', 'name', 'first', 'last', 'age', 'nation', 'photo', 'tid', 'team', 'tlogo', 'apps', 'mins', 'goals', 'assists'), S300_Feed::get('football/leagues/1/2026.json')['data']['topscorers'] ?? array()), 0, 8);
$feed = s300_fb_day(s300_day());
$done = array_merge(s300_event_pick($feed['items'], 'ft'), s300_event_pick(s300_fb_day(s300_day(-1))['items'], 'ft'));
$big = array_values(array_filter($done, fn ($e) => in_array((int) $e['league']['id'], S300_SITE['top_leagues'], true)));
$done = $big ?: $done;
usort($done, fn ($a, $b) => $b['hot'] <=> $a['hot']);
$done = array_slice($done, 0, $big ? 8 : 5);
usort($done, fn ($a, $b) => $b['ts'] <=> $a['ts']);
?>
<div class="s300-outer s300-local">
    <section class="s300-years">
        <div class="s300-years-side">
            <header class="s300-years-head">
                <h1>Lịch sử bóng đá</h1>
                <p>Cuộn giấy bắt đầu ở năm <?php echo array_key_first($miles); ?>. Mỗi nhà vô địch để lại một dấu triện bên trục năm.</p>
                <div class="s300-newest">
                    <?php echo s300_chop($first); ?>
                    <p><small>Triện mới nhất</small><b>World Cup <?php echo (int) $year; ?></b>Á quân <?php echo esc_html($second); ?><?php if ($score !== '') : ?><span>Tỷ số <?php echo esc_html($score); ?></span><?php endif; ?></p>
                </div>
                <ul class="s300-legend">
                    <li class="s300-legend-world">World Cup, triện nền đỏ</li>
                    <li class="s300-legend-euro">Euro, triện viền đỏ</li>
                </ul>
                <nav class="s300-jump" aria-label="Tới năm">
                    <?php foreach ($jumps as $y) : ?>
                        <a href="#nam-<?php echo (int) $y; ?>"><?php echo (int) $y; ?></a>
                    <?php endforeach; ?>
                </nav>
            </header>
            <section class="s300-counts">
                <header class="s300-counts-head">
                    <h2>Ai đóng triện nhiều nhất</h2>
                    <a href="<?php echo esc_url(s300_url('champions')); ?>">Mở sổ vô địch</a>
                </header>
                <div>
                    <section>
                        <h3>World Cup</h3>
                        <?php echo s300_tally($world); ?>
                    </section>
                    <section>
                        <h3>Cúp C1 từ năm 2000</h3>
                        <?php echo s300_tally($rolls['Cúp C1 châu Âu từ năm 2000'], 9); ?>
                    </section>
                </div>
            </section>
        </div>
        <ol class="s300-axis">
            <?php foreach ($miles as $y => [$cup, $kind, $row]) : ?>
                <li class="s300-mile s300-mile-<?php echo esc_attr($kind . ($y < 1960 ? ' s300-mile-early' : '') . ($y === 1950 ? ' s300-mile-pause' : '')); ?>" id="nam-<?php echo (int) $y; ?>">
                    <b><?php echo (int) $y; ?></b>
                    <?php echo s300_chop($row[0], $kind === 'euro' ? 'line' : 'full'); ?>
                    <p><span class="s300-sr"><?php echo esc_html($cup); ?>, </span>á quân <?php echo esc_html($row[1]); ?><?php if ($row[2] !== '') : ?> <small><?php echo esc_html($row[2]); ?></small><?php endif; ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
    <?php if ($path) : ?>
        <section class="s300-chapter">
            <div>
                <h2>Chương mới nhất: World Cup 2026</h2>
                <p>Tám trận cuối, đọc từ trận chung kết ngược lên.</p>
                <?php echo implode('', array_map('s300_ui_event', $path)); ?>
            </div>
            <?php if ($boots) : ?>
                <div>
                    <h2>Chân sút của giải</h2>
                    <p>Số bàn theo nguồn dữ liệu.</p>
                    <ol class="s300-boots">
                        <?php foreach ($boots as $r) : ?>
                            <li><strong><?php echo (int) $r['goals']; ?></strong><span><?php echo esc_html(html_entity_decode((string) $r['name'], ENT_QUOTES | ENT_HTML5)); ?> <small><?php echo esc_html(s300_team_name((string) $r['team'])); ?></small></span></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
    <section class="s300-chapter">
        <div>
            <h2>Vừa ghi thêm vào cuộn</h2>
            <p>Các trận lớn đã xong hôm nay và hôm qua.</p>
            <?php echo $done ? implode('', array_map('s300_ui_event', $done)) : s300_none($feed, 'Hai ngày qua chưa có trận nào kết thúc.'); ?>
        </div>
        <div class="s300-doors">
            <h2>Tra trong sách</h2>
            <?php foreach (array('records' => array('Kỷ lục mùa giải', 'Trận đậm nhất, chuỗi dài nhất của mùa này'), 'scorers' => array('Bảng ghi bàn', 'Ai đang dẫn đầu cuộc đua ghi bàn'), 'laws' => array('Luật bóng đá', 'Mười bảy điều luật, tóm tắt bằng lời thường'), 'standings' => array('Bảng xếp hạng', 'Thứ hạng các giải lớn tới hôm nay')) as $view => [$name, $text]) : ?>
                <a href="<?php echo esc_url(s300_url($view)); ?>"><b><?php echo esc_html($name); ?></b><?php echo esc_html($text); ?></a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php echo s300_posts_zone('Chuyện chép lại', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s300-prose s300-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
