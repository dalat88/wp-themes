<?php
defined('ABSPATH') || exit;
$ctx = knmw_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knmw-outer">
    <?php echo knmw_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knmw_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knmw-slab"><?php echo knmw_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knmw-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (knmw_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knmw-tourneycard" href="<?php echo esc_url(knmw_league_url($f)); ?>">
                    <?php echo knmw_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knmw_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
