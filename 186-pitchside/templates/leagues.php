<?php
defined('ABSPATH') || exit;
$ctx = ps_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="ps-holder">
    <?php echo ps_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . ps_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="ps-slab"><?php echo ps_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="ps-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (ps_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="ps-divisioncard" href="<?php echo esc_url(ps_league_url($f)); ?>">
                    <?php echo ps_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo ps_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
