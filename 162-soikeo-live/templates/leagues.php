<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="sklv-outer">
    <?php echo sklv_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . sklv_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="sklv-block"><?php echo sklv_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="sklv-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (sklv_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="sklv-leaguetile" href="<?php echo esc_url(sklv_league_url($f)); ?>">
                    <?php echo sklv_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo sklv_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
