<?php
defined('ABSPATH') || exit;
$ctx = knk_ctx();
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top(array(array(KNK_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], knk_seo_text('trends', 'short')); ?>
        <section class="knk-sheet"><?php echo knk_mk_trends_table(); ?></section>
        <div class="knk-threat">
            <?php foreach (knk_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="knk-sheet"><header class="knk-sheet-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="knk-sheet-middle"><ol class="knk-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo knk_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo knk_intro('trends'); ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
