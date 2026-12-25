<?php
defined('ABSPATH') || exit;
$ctx = bdtv_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdtv_slug') === '';
get_header();
?>
<div class="bdtv-container bdtv-mesh">
    <div class="bdtv-listfeed">
        <?php echo bdtv_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdtv_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdtv_seo_text('standings', 'short')); ?>
        <nav class="bdtv-tablets" aria-label="Giải nổi bật">
            <?php foreach (bdtv_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdtv-roundtag' . ($active ? ' bdtv-st-active' : '') . '" href="' . esc_url(bdtv_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdtv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdtv-roundtag" aria-disabled="true">' . bdtv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdtv-frame">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdtv_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdtv-frame-upperbar bdtv-st-league">
                    <h2><?php echo bdtv_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdtv-chooseone" action="<?php echo esc_url($is_index ? bdtv_url('standings') : bdtv_standings_url($data['league'])); ?>">
                            <label for="bdtv-cycle">Mùa</label>
                            <select id="bdtv-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDTV_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdtv-frame-middle"><?php echo bdtv_tables($data['groups']); ?></div>
                <p class="bdtv-frame-bedrock"><a href="<?php echo esc_url(bdtv_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdtv_intro('standings');
        }
        ?>
    </div>
    <aside class="bdtv-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
