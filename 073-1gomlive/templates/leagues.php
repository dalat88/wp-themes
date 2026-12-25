<?php
defined('ABSPATH') || exit;
$ctx = gml_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gml-container">
    <?php echo gml_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gml_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gml-pane"><?php echo gml_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gml-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (gml_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gml-compcard" href="<?php echo esc_url(gml_league_url($f)); ?>">
                    <?php echo gml_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gml_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
