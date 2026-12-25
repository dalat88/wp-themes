<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tll-holder">
    <?php echo tll_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tll_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tll-slab"><?php echo tll_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tll-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (tll_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tll-tourneycard" href="<?php echo esc_url(tll_league_url($f)); ?>">
                    <?php echo tll_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tll_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
