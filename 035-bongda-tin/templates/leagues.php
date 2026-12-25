<?php
defined('ABSPATH') || exit;
$ctx = bdtn_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdtn-casing">
    <?php echo bdtn_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdtn_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdtn-frame"><?php echo bdtn_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdtn-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bdtn_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdtn-tourneycard" href="<?php echo esc_url(bdtn_league_url($f)); ?>">
                    <?php echo bdtn_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdtn_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
