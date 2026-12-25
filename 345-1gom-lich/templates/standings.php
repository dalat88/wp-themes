<?php
defined('ABSPATH') || exit;
$ctx = goli_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('goli_slug') === '';
get_header();
?>
<div class="goli-container goli-gridbox">
    <div class="goli-flow">
        <?php echo goli_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', goli_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], goli_seo_text('standings', 'short')); ?>
        <nav class="goli-tablets" aria-label="Giải nổi bật">
            <?php foreach (goli_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="goli-oval' . ($active ? ' goli-when-active' : '') . '" href="' . esc_url(goli_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . goli_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="goli-oval" aria-disabled="true">' . goli_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="goli-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo goli_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="goli-block-capline goli-when-league">
                    <h2><?php echo goli_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="goli-pickmenu" action="<?php echo esc_url($is_index ? goli_url('standings') : goli_standings_url($data['league'])); ?>">
                            <label for="goli-seasonbox">Mùa</label>
                            <select id="goli-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOLI_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="goli-block-content"><?php echo goli_tables($data['groups']); ?></div>
                <p class="goli-block-closing"><a href="<?php echo esc_url(goli_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo goli_intro('standings');
        }
        ?>
    </div>
    <aside class="goli-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
