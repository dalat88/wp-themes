<?php
defined('ABSPATH') || exit;
$ctx = bdhh_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdhh-shellbox">
    <?php echo bdhh_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdhh_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdhh-block"><?php echo bdhh_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdhh-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bdhh_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdhh-leaguebox" href="<?php echo esc_url(bdhh_league_url($f)); ?>">
                    <?php echo bdhh_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdhh_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
