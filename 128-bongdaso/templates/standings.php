<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bds_slug') === '';
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bds_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bds_seo_text('standings', 'short')); ?>
        <nav class="bds-tablets" aria-label="Giải nổi bật">
            <?php foreach (bds_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bds-oval' . ($active ? ' bds-be-active' : '') . '" href="' . esc_url(bds_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bds_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bds-oval" aria-disabled="true">' . bds_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bds-pane">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bds_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bds-pane-header bds-be-league">
                    <h2><?php echo bds_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bds-chooseone" action="<?php echo esc_url($is_index ? bds_url('standings') : bds_standings_url($data['league'])); ?>">
                            <label for="bds-annual">Mùa</label>
                            <select id="bds-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDS_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bds-pane-core"><?php echo bds_tables($data['groups']); ?></div>
                <p class="bds-pane-base"><a href="<?php echo esc_url(bds_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bds_intro('standings');
        }
        ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
