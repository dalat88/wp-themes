<?php
defined('ABSPATH') || exit;

[, $stones] = S269_CHAMPIONS['Euro'];
$cup = s269_fb_league(4, 2024);
$road = s269_road($cup['items']);
$won = count(array_filter($road, fn ($r) => $r['us']['win']));
$rounds = s269_fb_rounds($cup['items']);
$n = s269_fb_totals($cup['items']);
$scorers = s269_fb_scorers(4);
$best = $scorers['items'] ? (int) $scorers['items'][0]['goals'] : 0;
$tops = array_values(array_filter($scorers['items'], fn ($p) => (int) $p['goals'] === $best));
$nations = s269_fb_league(5);
$table = s269_fb_table(5);
$first = array_slice(array_values(array_filter($table['items'], fn ($g) => str_contains($g['name'], 'League A'))), 0, 4);
$soon = s269_event_pick($nations['items'], 'ns');
$last = array_values(array_filter($soon, fn ($e) => preg_match('/^(Tứ kết|Bán kết|Chung kết)/u', $e['round'])));
$soon = array_slice($last ?: $soon, 0, 8);
$span = $nations['items'] ? array(s269_time('Y', $nations['items'][0]['ts']), s269_time('y', end($nations['items'])['ts'])) : array();
$done = array_slice(array_reverse(s269_event_pick($nations['items'], 'ft')), 0, 8);
$count = array();
foreach (array_column($stones, 0) as $team) {
    $team = $team === 'Tây Đức' ? 'Đức' : $team;
    $count[$team] = ($count[$team] ?? 0) + 1;
}
arsort($count);
?>
<div class="s269-euro">
    <section class="s269-euro-top">
        <div class="s269-outer s269-euro-words">
            <h1>Euro</h1>
            <?php if ($road) : ?>
                <div>
                    <h2><?php echo esc_html($road[0]['us']['name']); ?> đi hết cây cầu 2024</h2>
                    <p><?php echo count($road); ?> trụ là <?php echo count($road); ?> trận, thắng <?php echo (int) $won; ?>. Trụ càng về cuối càng cao. <span class="s269-pan-hint">Kéo ngang để đi hết cầu. </span><a href="<?php echo esc_url(s269_url('rounds')); ?>">Kết quả cả giải</a></p>
                </div>
            <?php endif; ?>
        </div>
        <?php if ($road) : ?>
            <div class="s269-scroller s269-bridge-pan" tabindex="0" aria-label="Đường đi của nhà vô địch"><?php echo s269_bridge($road); ?></div>
        <?php else : ?>
            <div class="s269-outer"><?php echo s269_state($cup, 'Kết quả Euro 2024 tạm thời chưa đọc được.'); ?></div>
        <?php endif; ?>
    </section>
    <div class="s269-outer s269-euro-body">
        <section>
            <header class="s269-euro-head">
                <h2>Giữa hai kỳ Euro: Nations League</h2>
                <p>Giải đội tuyển châu Âu đang đá<?php echo $span ? ', mùa ' . esc_html(implode('/', $span)) : ''; ?>. <?php if ($nations['league']['url'] !== '') : ?><a href="<?php echo esc_url($nations['league']['url']); ?>">Trang Nations League</a><?php endif; ?></p>
            </header>
            <?php if ($soon) : ?>
                <h3><?php echo $last ? esc_html(str_replace('League', 'hạng', $soon[0]['round']) . ', tháng ' . s269_time('n/Y', $soon[0]['ts'])) : 'Cặp đấu tiếp theo'; ?></h3>
                <div class="s269-spans"><?php echo implode('', array_map('s269_ui_event', $soon)); ?></div>
            <?php elseif ($done) : ?>
                <h3>Kết quả gần nhất</h3>
                <div class="s269-spans"><?php echo implode('', array_map('s269_ui_event', $done)); ?></div>
            <?php else : ?>
                <?php echo s269_none($nations, 'Nguồn chưa có trận nào của mùa này.'); ?>
            <?php endif; ?>
            <?php if ($first) : ?>
                <div class="s269-signposts"><?php echo implode('', array_map(fn ($g) => s269_rank_table($g, 5), $first)); ?></div>
            <?php endif; ?>
        </section>
        <section>
            <header class="s269-euro-head">
                <h2>Cột mốc từ 1960</h2>
                <p>Mỗi bốn năm một cột, ghi đội vô địch. <a href="<?php echo esc_url(s269_url('champions')); ?>">Bảng vàng đầy đủ</a></p>
            </header>
            <ol class="s269-stones">
                <li class="s269-stone s269-stone-next"><b>2028</b><span><strong>còn chờ</strong></span></li>
                <?php foreach ($stones as $year => [$one, $two]) : ?>
                    <?php echo s269_stone((int) $year, $one, $two); ?>
                <?php endforeach; ?>
            </ol>
            <p class="s269-stones-sum">Nhiều cúp nhất: <?php echo esc_html(implode(', ', array_map(fn ($team, $c) => $team . ' ' . $c, array_keys(array_slice($count, 0, 4)), array_slice($count, 0, 4)))); ?>. Cúp của Tây Đức tính cho Đức.</p>
        </section>
        <section>
            <header class="s269-euro-head">
                <h2>Những nhịp cuối ở Đức 2024</h2>
                <?php if ($n['done']) : ?>
                    <p><?php echo (int) $n['done']; ?> trận, <?php echo (int) $n['goals']; ?> bàn thắng cả giải.</p>
                <?php endif; ?>
            </header>
            <?php if (isset($rounds['Tứ kết'], $rounds['Bán kết'], $rounds['Chung kết'])) : ?>
                <div class="s269-late">
                    <?php foreach (array('Tứ kết', 'Bán kết', 'Chung kết') as $round) : ?>
                        <section>
                            <h3><?php echo esc_html($round); ?></h3>
                            <?php echo implode('', array_map('s269_ui_event', $rounds[$round])); ?>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <?php echo s269_none($cup, 'Vòng loại trực tiếp chưa có trong nguồn.'); ?>
            <?php endif; ?>
        </section>
        <?php if ($tops) : ?>
            <section class="s269-riders">
                <header>
                    <h2><?php echo count($tops) > 1 ? count($tops) . ' người cùng ghi ' . $best . ' bàn' : 'Vua phá lưới với ' . $best . ' bàn'; ?></h2>
                    <p>Đầu danh sách ghi bàn Euro <?php echo esc_html((string) $scorers['season']); ?>. <a href="<?php echo esc_url(s269_url('scorers')); ?>">Xem tiếp</a></p>
                </header>
                <ul>
                    <?php foreach (array_slice($tops, 0, 6) as $p) : ?>
                        <li><?php if ($p['photo'] !== '') : ?><img src="<?php echo esc_url($p['photo']); ?>" alt="<?php echo esc_attr($p['name']); ?>" width="84" height="84" loading="lazy" decoding="async"><?php endif; ?><b><?php echo esc_html($p['name']); ?></b><small><?php echo esc_html(s269_team_name((string) $p['club']['name'])); ?></small></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
        <?php echo s269_posts_zone('Sổ tay qua cầu', 4); ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s269-prose s269-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
