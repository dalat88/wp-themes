<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knm-holder">
    <?php echo knm_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knm_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knm-section"><?php echo knm_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knm-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (knm_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knm-compcard" href="<?php echo esc_url(knm_league_url($f)); ?>">
                    <?php echo knm_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knm_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
