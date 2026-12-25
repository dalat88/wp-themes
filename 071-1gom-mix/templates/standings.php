<?php
defined('ABSPATH') || exit;
$ctx = gomx_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gomx_slug') === '';
get_header();
?>
<div class="gomx-casing gomx-gridbox">
    <div class="gomx-flow">
        <?php echo gomx_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gomx_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gomx_seo_text('standings', 'short')); ?>
        <nav class="gomx-capsules" aria-label="Giải nổi bật">
            <?php foreach (gomx_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gomx-roundtag' . ($active ? ' gomx-by-active' : '') . '" href="' . esc_url(gomx_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gomx_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gomx-roundtag" aria-disabled="true">' . gomx_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gomx-sheet">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gomx_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gomx-sheet-capline gomx-by-league">
                    <h2><?php echo gomx_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gomx-optmenu" action="<?php echo esc_url($is_index ? gomx_url('standings') : gomx_standings_url($data['league'])); ?>">
                            <label for="gomx-yearset">Mùa</label>
                            <select id="gomx-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOMX_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gomx-sheet-inner"><?php echo gomx_tables($data['groups']); ?></div>
                <p class="gomx-sheet-sole"><a href="<?php echo esc_url(gomx_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gomx_intro('standings');
        }
        ?>
    </div>
    <aside class="gomx-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
