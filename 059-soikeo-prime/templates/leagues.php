<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skpr-shellbox">
    <?php echo skpr_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skpr_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skpr-unit"><?php echo skpr_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skpr-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (skpr_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skpr-divisioncard" href="<?php echo esc_url(skpr_league_url($f)); ?>">
                    <?php echo skpr_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skpr_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
