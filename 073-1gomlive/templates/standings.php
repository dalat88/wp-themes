<?php
defined('ABSPATH') || exit;
$ctx = gml_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gml_slug') === '';
get_header();
?>
<div class="gml-container gml-matrix">
    <div class="gml-listfeed">
        <?php echo gml_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gml_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gml_seo_text('standings', 'short')); ?>
        <nav class="gml-roundtags" aria-label="Giải nổi bật">
            <?php foreach (gml_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gml-lozenge' . ($active ? ' gml-at-active' : '') . '" href="' . esc_url(gml_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gml_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gml-lozenge" aria-disabled="true">' . gml_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gml-pane">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gml_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gml-pane-heading gml-at-league">
                    <h2><?php echo gml_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gml-pulldown" action="<?php echo esc_url($is_index ? gml_url('standings') : gml_standings_url($data['league'])); ?>">
                            <label for="gml-cycle">Mùa</label>
                            <select id="gml-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GML_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gml-pane-middle"><?php echo gml_tables($data['groups']); ?></div>
                <p class="gml-pane-tailend"><a href="<?php echo esc_url(gml_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gml_intro('standings');
        }
        ?>
    </div>
    <aside class="gml-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
