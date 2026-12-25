<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top(array(array(KNA_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], kna_seo_text('trends', 'short')); ?>
        <section class="kna-sheet"><?php echo kna_mk_trends_table(); ?></section>
        <div class="kna-push">
            <?php foreach (kna_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="kna-sheet"><header class="kna-sheet-titlebar"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="kna-sheet-bulk"><ol class="kna-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo kna_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo kna_intro('trends'); ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
