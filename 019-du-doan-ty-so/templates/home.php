<?php
defined('ABSPATH') || exit;

$lit = s135_lit_matches(8);
$seasons = array();
foreach (array_slice(array_values(array_diff(S135_SITE['top_leagues'], array(2, 3))), 0, 4) as $id) {
    $season = s135_fb_league((int) $id);
    $n = s135_fb_totals(s135_fb_counted($season['items']));
    if ($n['done'] > 9) {
        $seasons[] = array('league' => $season['league'], 'n' => $n, 'share' => array_map(fn ($k) => 100 * $k / $n['done'], $n['scores']));
    }
}
$done = array_slice(array_reverse(s135_event_pick(s135_fb_league((int) S135_SITE['top_leagues'][0])['items'], 'ft')), 0, 8);
?>
<section class="s135-spread" data-matrix>
    <div class="s135-spread-side">
        <h1>Dự đoán tỷ&nbsp;số trên ma&nbsp;trận năm nhân&nbsp;năm</h1>
        <p>Chọn một trận. Ô càng sáng, tỷ số càng dễ xảy ra. Phần trăm đổi từ giá tỷ số của nguồn và không phải lời khuyên.</p>
        <?php if ($lit['items']) : ?>
            <div class="s135-keys-list" role="group" aria-label="Chọn trận">
                <?php foreach ($lit['items'] as $i => $c) : ?>
                    <button type="button" data-key aria-pressed="<?php echo $i ? 'false' : 'true'; ?>"><span><?php echo esc_html($c['home']['name']); ?><br><?php echo esc_html($c['away']['name']); ?></span><small><?php echo esc_html(s135_time('H:i', $c['ts'])); ?><br><?php echo esc_html(s135_time('d/m', $c['ts'])); ?></small></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="s135-spread-main">
        <?php if ($lit['items']) : ?>
            <?php foreach ($lit['items'] as $i => $c) :
                $best = (string) array_key_first($c['scores']);
                ?>
                <div data-grid<?php echo $i ? ' hidden' : ''; ?>>
                    <?php echo s135_matrix($c['scores'], array($c['home']['name'], $c['away']['name'])); ?>
                    <p class="s135-spread-note"><span><?php echo esc_html($c['league']['name']); ?></span><span>Ô sáng nhất: <b><?php echo esc_html($best . ', ' . s135_number($c['scores'][$best], 1) . '%'); ?></b></span><?php if ($c['url'] !== '') : ?><a href="<?php echo esc_url($c['url']); ?>">Mở trận<?php echo s135_icon('go', 18); ?></a><?php endif; ?></p>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <?php echo s135_none($lit, 'Nguồn chưa có giá tỷ số cho năm ngày tới. Phần thống kê tỷ số thật bên dưới vẫn đủ.'); ?>
        <?php endif; ?>
    </div>
</section>
<?php if ($seasons) : ?>
    <section class="s135-real" aria-labelledby="s135-real-name">
        <div class="s135-real-say">
            <h2 id="s135-real-name">Mùa này đã ra sao</h2>
            <p>Cùng một lưới, nhưng tô bằng tỷ số thật của các trận đã xong. Hàng là bàn của chủ nhà, cột là bàn của khách.</p>
            <a href="<?php echo esc_url(s135_url('stats')); ?>">Số liệu từng giải<?php echo s135_icon('go', 18); ?></a>
        </div>
        <?php foreach ($seasons as $s) :
            $top = (string) array_key_first($s['n']['scores']);
            ?>
            <div class="s135-real-one">
                <h3><?php echo esc_html($s['league']['name']); ?></h3>
                <?php echo s135_dots($s['share']); ?>
                <p><b><?php echo esc_html($top); ?></b> gặp nhiều nhất: <?php echo $s['n']['scores'][$top]; ?> trong <?php echo $s['n']['done']; ?> trận</p>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php if ($done) : ?>
    <section class="s135-lately" aria-labelledby="s135-lately-name">
        <header class="s135-belt-head"><h2 id="s135-lately-name">Tám tỷ số vừa chốt</h2><a href="<?php echo esc_url(s135_url('results')); ?>">Mọi kết quả<?php echo s135_icon('go', 18); ?></a></header>
        <div class="s135-grouping-list"><?php echo implode('', array_map('s135_ui_event', $done)); ?></div>
    </section>
<?php endif; ?>
<?php if ($reads = s135_posts(7)) : ?>
    <section class="s135-texts" aria-labelledby="s135-texts-name">
        <header class="s135-belt-head"><h2 id="s135-texts-name">Đọc về tỷ số</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết<?php echo s135_icon('go', 18); ?></a></header>
        <?php echo s135_post_grid($reads); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s135-prose s135-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
