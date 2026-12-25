<?php
defined('ABSPATH') || exit;
$ctx = goli_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="goli-container">
    <?php echo goli_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . goli_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="goli-block"><?php echo goli_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="goli-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (goli_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="goli-leaguebox" href="<?php echo esc_url(goli_league_url($f)); ?>">
                    <?php echo goli_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo goli_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
