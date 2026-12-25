<?php
defined('ABSPATH') || exit;
$ctx = kngd_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kngd-outer">
    <?php echo kngd_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kngd_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kngd-unit"><?php echo kngd_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kngd-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kngd_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kngd-leaguebox" href="<?php echo esc_url(kngd_league_url($f)); ?>">
                    <?php echo kngd_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kngd_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
