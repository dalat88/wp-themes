<?php
defined('ABSPATH') || exit;
$ctx = bdl_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdl-shellbox">
    <?php echo bdl_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdl_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdl-shelf"><?php echo bdl_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdl-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bdl_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdl-leaguebox" href="<?php echo esc_url(bdl_league_url($f)); ?>">
                    <?php echo bdl_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdl_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
