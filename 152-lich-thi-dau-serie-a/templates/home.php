<?php
defined('ABSPATH') || exit;

$season = s118_fb_league(135);
$rounds = s118_fb_rounds($season['items']);
$now = $rounds ? s118_fb_round_now($rounds) : '';
$here = $rounds[$now] ?? array();
$names = array_map('strval', array_keys($rounds));
$at = array_search($now, $names, true);
$after = $at === false ? '' : ($names[$at + 1] ?? '');
$table = s118_fb_table(135);
$scorers = s118_fb_scorers(135);
$n = s118_fb_totals(s118_fb_counted($season['items']));
$live = (bool) array_filter($here, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS);
$posts = s118_posts(12);
?>
<div class="s118-front">
    <header class="s118-opening">
        <h1>Lịch thi đấu Serie A<?php echo $now !== '' ? ', ' . esc_html(mb_strtolower($now)) : ''; ?></h1>
        <?php if ($here) : ?>
            <p><?php echo esc_html(s118_opening($now, $here)); ?></p>
        <?php endif; ?>
    </header>
    <div class="s118-columns">
        <section class="s118-stackcol s118-stackcol-mid">
            <h2>Lịch vòng này <small>giờ Việt Nam</small></h2>
            <?php echo $here ? s118_live('round', s118_state($season, '') . s118_listing($here), $live) : s118_none($season, 'Nguồn chưa có lịch Serie A của mùa này.'); ?>
            <?php if ($after !== '') : ?>
                <h2><?php echo esc_html($after); ?> <small><a href="<?php echo esc_url(s118_sheet_url($after)); ?>">mở trang vòng này</a></small></h2>
                <ul class="s118-brief">
                    <?php foreach ($rounds[$after] as $e) : ?>
                        <li><time><?php echo esc_html(s118_time('d/m H:i', $e['ts'])); ?></time><span><?php echo esc_html($e['home']['name'] . ' – ' . $e['away']['name']); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
        <?php if ($posts) : ?>
            <section class="s118-stackcol s118-stackcol-left">
                <h2>Bài đọc</h2>
                <?php echo s118_post_grid(array_slice($posts, 0, 8), 's118-articles-column'); ?>
                <p class="s118-stackcol-more"><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài đọc</a></p>
            </section>
        <?php endif; ?>
        <section class="s118-stackcol s118-stackcol-right">
            <h2>Bảng điểm</h2>
            <?php echo $table['items'] ? s118_rank_table($table['items'][0], 135, 0, false) . s118_rank_keys($table['items'][0]) : s118_state($table, 'Mùa này chưa có thứ hạng.'); ?>
            <p class="s118-stackcol-more"><a href="<?php echo esc_url(s118_url('standings', array(135, ''))); ?>">Bản có đủ thắng, hoà, thua</a></p>
            <?php if ($n['done']) : ?>
                <blockquote class="s118-figure"><b><?php echo esc_html(s118_number($n['goals'] / $n['done'], 2)); ?></b> bàn mỗi trận sau <?php echo (int) $n['done']; ?> trận đã chốt. Chủ nhà thắng <?php echo (int) round(100 * $n['home'] / $n['done']); ?>%, hoà <?php echo (int) round(100 * $n['draw'] / $n['done']); ?>%.</blockquote>
            <?php endif; ?>
            <?php if ($scorers['items']) : ?>
                <h2>Chân sút</h2>
                <?php echo s118_fb_late($scorers); ?>
                <ol class="s118-guns">
                    <?php foreach (array_slice($scorers['items'], 0, 6) as $p) : ?>
                        <li><span><?php echo esc_html($p['name']); ?> <em><?php echo esc_html($p['club']['name']); ?></em></span><b><?php echo (int) $p['goals']; ?></b></li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>
    </div>
    <section class="s118-lower">
        <h2>Lật tới vòng</h2>
        <?php echo s118_leafing($rounds, $now); ?>
    </section>
    <?php if (count($posts) > 8) : ?>
        <section class="s118-lower">
            <h2>Trang trong</h2>
            <?php echo s118_post_grid(array_slice($posts, 8), 's118-articles-foot'); ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s118-prose s118-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
