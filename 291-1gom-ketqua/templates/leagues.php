<?php
defined('ABSPATH') || exit;
$ctx = gokq_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gokq-casing">
    <?php echo gokq_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gokq_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gokq-bay"><?php echo gokq_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gokq-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (gokq_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gokq-leaguetile" href="<?php echo esc_url(gokq_league_url($f)); ?>">
                    <?php echo gokq_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gokq_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
