<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(array(array(UTTS_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utts_seo_text('trends', 'short')); ?>
        <section class="utts-slab"><?php echo utts_mk_trends_table(); ?></section>
        <div class="utts-push">
            <?php foreach (utts_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utts-slab"><header class="utts-slab-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utts-slab-core"><ol class="utts-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utts_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utts_intro('trends'); ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
