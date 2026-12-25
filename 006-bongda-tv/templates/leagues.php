<?php
defined('ABSPATH') || exit;
$ctx = bdtv_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdtv-container">
    <?php echo bdtv_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdtv_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdtv-frame"><?php echo bdtv_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdtv-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bdtv_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdtv-tourneycard" href="<?php echo esc_url(bdtv_league_url($f)); ?>">
                    <?php echo bdtv_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdtv_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
