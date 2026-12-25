<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array(KQB_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], kqb_seo_text('trends', 'short')); ?>
        <section class="kqb-shelf"><?php echo kqb_mk_trends_table(); ?></section>
        <div class="kqb-push">
            <?php foreach (kqb_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="kqb-shelf"><header class="kqb-shelf-masthead"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="kqb-shelf-content"><ol class="kqb-frontrunners"><?php foreach ($s['attack'] as $t) : ?><li><?php echo kqb_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo kqb_intro('trends'); ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
