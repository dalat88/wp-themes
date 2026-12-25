<?php
defined('ABSPATH') || exit;
$ctx = md_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('md_slug') === '';
get_header();
?>
<div class="md-envelope md-mosaic">
    <div class="md-listfeed">
        <?php echo md_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', md_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], md_seo_text('standings', 'short')); ?>
        <nav class="md-capsules" aria-label="Giải nổi bật">
            <?php foreach (md_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="md-oval' . ($active ? ' md-at-active' : '') . '" href="' . esc_url(md_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . md_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="md-oval" aria-disabled="true">' . md_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="md-frame">
            <?php if (is_wp_error($data)) : ?>
                <?php echo md_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="md-frame-masthead md-at-league">
                    <h2><?php echo md_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="md-pulldown" action="<?php echo esc_url($is_index ? md_url('standings') : md_standings_url($data['league'])); ?>">
                            <label for="md-campaign">Mùa</label>
                            <select id="md-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(MD_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="md-frame-middle"><?php echo md_tables($data['groups']); ?></div>
                <p class="md-frame-underside"><a href="<?php echo esc_url(md_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo md_intro('standings');
        }
        ?>
    </div>
    <aside class="md-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
