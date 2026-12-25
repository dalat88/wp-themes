<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('xlc_slug') === '';
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', xlc_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], xlc_seo_text('standings', 'short')); ?>
        <nav class="xlc-beads" aria-label="Giải nổi bật">
            <?php foreach (xlc_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="xlc-capsule' . ($active ? ' xlc-so-active' : '') . '" href="' . esc_url(xlc_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . xlc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="xlc-capsule" aria-disabled="true">' . xlc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="xlc-compartment">
            <?php if (is_wp_error($data)) : ?>
                <?php echo xlc_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="xlc-compartment-caption xlc-so-league">
                    <h2><?php echo xlc_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="xlc-optmenu" action="<?php echo esc_url($is_index ? xlc_url('standings') : xlc_standings_url($data['league'])); ?>">
                            <label for="xlc-seasonbox">Mùa</label>
                            <select id="xlc-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(XLC_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="xlc-compartment-bulk"><?php echo xlc_tables($data['groups']); ?></div>
                <p class="xlc-compartment-sole"><a href="<?php echo esc_url(xlc_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo xlc_intro('standings');
        }
        ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
