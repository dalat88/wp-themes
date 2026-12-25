<?php
defined('ABSPATH') || exit;
$ctx = bdlv_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdlv_slug') === '';
get_header();
?>
<div class="bdlv-holder bdlv-matrix">
    <div class="bdlv-flow">
        <?php echo bdlv_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdlv_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdlv_seo_text('standings', 'short')); ?>
        <nav class="bdlv-capsules" aria-label="Giải nổi bật">
            <?php foreach (bdlv_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdlv-oval' . ($active ? ' bdlv-may-active' : '') . '" href="' . esc_url(bdlv_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdlv-oval" aria-disabled="true">' . bdlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdlv-tray">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdlv_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdlv-tray-header bdlv-may-league">
                    <h2><?php echo bdlv_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdlv-optmenu" action="<?php echo esc_url($is_index ? bdlv_url('standings') : bdlv_standings_url($data['league'])); ?>">
                            <label for="bdlv-cycle">Mùa</label>
                            <select id="bdlv-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDLV_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdlv-tray-middle"><?php echo bdlv_tables($data['groups']); ?></div>
                <p class="bdlv-tray-closing"><a href="<?php echo esc_url(bdlv_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdlv_intro('standings');
        }
        ?>
    </div>
    <aside class="bdlv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
