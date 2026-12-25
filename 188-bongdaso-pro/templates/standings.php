<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdp_slug') === '';
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdp_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdp_seo_text('standings', 'short')); ?>
        <nav class="bdp-beads" aria-label="Giải nổi bật">
            <?php foreach (bdp_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdp-lozenge' . ($active ? ' bdp-by-active' : '') . '" href="' . esc_url(bdp_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdp_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdp-lozenge" aria-disabled="true">' . bdp_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdp-compartment">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdp_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdp-compartment-topline bdp-by-league">
                    <h2><?php echo bdp_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdp-selectbox" action="<?php echo esc_url($is_index ? bdp_url('standings') : bdp_standings_url($data['league'])); ?>">
                            <label for="bdp-term">Mùa</label>
                            <select id="bdp-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDP_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdp-compartment-bulk"><?php echo bdp_tables($data['groups']); ?></div>
                <p class="bdp-compartment-basement"><a href="<?php echo esc_url(bdp_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdp_intro('standings');
        }
        ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
