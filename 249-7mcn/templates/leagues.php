<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="mcn-envelope">
    <?php echo mcn_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . mcn_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="mcn-frame"><?php echo mcn_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="mcn-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (mcn_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="mcn-leaguebox" href="<?php echo esc_url(mcn_league_url($f)); ?>">
                    <?php echo mcn_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo mcn_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
