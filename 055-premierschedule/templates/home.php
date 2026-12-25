<?php
defined('ABSPATH') || exit;

$season = s216_fb_league(39);
$table = s216_fb_table(39);
$rounds = array_filter(s216_fb_rounds($season['items']), fn ($name) => (bool) preg_match('/^Vòng \d+$/u', (string) $name), ARRAY_FILTER_USE_KEY);
$now = $rounds ? s216_fb_round_now($rounds) : '';
$at = (int) array_search($now, array_map('strval', array_keys($rounds)), true);
$near = array_slice($rounds, max(0, min($at - 2, count($rounds) - 10)), 10, true);
$rows = $table['items'][0]['rows'] ?? array();
$ranks = array();
foreach ($rows as $r) {
    $ranks[$r['team']['id']] = (int) $r['rk'];
}
$close = array();
foreach (s216_event_pick($rounds[$now] ?? array(), 'ns') as $e) {
    $a = $ranks[$e['home']['id']] ?? 0;
    $b = $ranks[$e['away']['id']] ?? 0;
    if ($a && $b) {
        $close[] = array('gap' => abs($a - $b), 'top' => min($a, $b), 'a' => $a, 'b' => $b, 'e' => $e);
    }
}
usort($close, fn ($x, $y) => array($x['gap'], $x['top']) <=> array($y['gap'], $y['top']));
?>
<div class="s216-pricer">
    <?php if ($near) : ?>
        <?php echo s216_book_tabs($near, $now); ?>
        <div class="s216-pricer-sheets">
            <?php
            $html = '';
            foreach ($near as $name => $items) {
                $html .= s216_book_page((string) $name, $items, $ranks, (string) $name === $now, (string) $name === $now);
            }
            echo $html;
            ?>
        </div>
    <?php else : ?>
        <h1>Lịch Ngoại hạng Anh</h1>
        <?php echo s216_state(s216_list(array(), $season), 'Nguồn chưa trả lịch của mùa này.'); ?>
    <?php endif; ?>
    <aside class="s216-margin">
        <?php if ($close) : ?>
            <section class="s216-sticky">
                <h2>Hai đội sát nhau nhất</h2>
                <p><b>Hạng <?php echo $close[0]['a']; ?> gặp hạng <?php echo $close[0]['b']; ?></b></p>
                <p><?php echo esc_html($close[0]['e']['home']['name'] . ' – ' . $close[0]['e']['away']['name'] . ', ' . s216_time('H:i d/m', $close[0]['e']['ts'])); ?></p>
            </section>
        <?php endif; ?>
        <?php if ($rows) : ?>
            <section class="s216-jot">
                <h2>Bảng điểm chép nhanh</h2>
                <ol>
                    <?php foreach ($rows as $i => $r) : ?>
                        <?php if ($i < 6 || $i > count($rows) - 4) : ?>
                            <li<?php echo $i === count($rows) - 3 ? ' class="s216-jot-cut"' : ''; ?>><i><?php echo (int) $r['rk']; ?></i><span><?php echo esc_html($r['team']['name']); ?></span><b><?php echo (int) $r['pts']; ?></b></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
                <a class="s216-section-link" href="<?php echo esc_url(s216_url('standings')); ?>">Cả hai mươi đội<?php echo s216_icon('go', 16); ?></a>
            </section>
        <?php endif; ?>
    </aside>
</div>
<?php if ($rounds) : ?>
    <section class="s216-toc">
        <h2>Mục lục mùa giải</h2>
        <ol>
            <?php foreach ($rounds as $name => $items) : ?>
                <?php $left = count(array_filter($items, fn ($e) => $e['state'] !== 'ft')); ?>
                <li class="<?php echo $left === 0 ? 's216-toc-done' : ($left < count($items) ? 's216-toc-part' : 's216-toc-wait'); ?>"><a href="<?php echo esc_url(s216_view_link('rounds', s216_slug((string) $name))); ?>"<?php echo (string) $name === $now ? ' aria-current="true"' : ''; ?>><b><?php echo esc_html((string) $name); ?></b><span><?php echo esc_html(s216_round_span($items)); ?></span><small><?php echo $left === 0 ? 'xong' : ($left < count($items) ? 'còn ' . $left : ''); ?></small></a></li>
            <?php endforeach; ?>
        </ol>
    </section>
<?php endif; ?>
<?php echo s216_posts_zone('Ghi thêm', 4); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s216-prose s216-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
