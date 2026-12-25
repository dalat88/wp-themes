<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('tlp_slug') === '';
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', tlp_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], tlp_seo_text('standings', 'short')); ?>
        <nav class="tlp-tablets" aria-label="Giải nổi bật">
            <?php foreach (tlp_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="tlp-lozenge' . ($active ? ' tlp-so-active' : '') . '" href="' . esc_url(tlp_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tlp_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="tlp-lozenge" aria-disabled="true">' . tlp_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="tlp-pane">
            <?php if (is_wp_error($data)) : ?>
                <?php echo tlp_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="tlp-pane-toprow tlp-so-league">
                    <h2><?php echo tlp_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="tlp-optmenu" action="<?php echo esc_url($is_index ? tlp_url('standings') : tlp_standings_url($data['league'])); ?>">
                            <label for="tlp-cycle">Mùa</label>
                            <select id="tlp-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(TLP_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="tlp-pane-inner"><?php echo tlp_tables($data['groups']); ?></div>
                <p class="tlp-pane-bedrock"><a href="<?php echo esc_url(tlp_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo tlp_intro('standings');
        }
        ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
