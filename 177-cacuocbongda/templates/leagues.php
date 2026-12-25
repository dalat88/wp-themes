<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="ccb-container">
    <?php echo ccb_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . ccb_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="ccb-pane"><?php echo ccb_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="ccb-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (ccb_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="ccb-cupcard" href="<?php echo esc_url(ccb_league_url($f)); ?>">
                    <?php echo ccb_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo ccb_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
