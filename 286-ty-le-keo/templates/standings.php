<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('tyl_slug') === '';
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', tyl_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], tyl_seo_text('standings', 'short')); ?>
        <nav class="tyl-capsules" aria-label="Giải nổi bật">
            <?php foreach (tyl_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="tyl-capsule' . ($active ? ' tyl-st-active' : '') . '" href="' . esc_url(tyl_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tyl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="tyl-capsule" aria-disabled="true">' . tyl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="tyl-frame">
            <?php if (is_wp_error($data)) : ?>
                <?php echo tyl_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="tyl-frame-capline tyl-st-league">
                    <h2><?php echo tyl_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="tyl-selectbox" action="<?php echo esc_url($is_index ? tyl_url('standings') : tyl_standings_url($data['league'])); ?>">
                            <label for="tyl-annual">Mùa</label>
                            <select id="tyl-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(TYL_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="tyl-frame-middle"><?php echo tyl_tables($data['groups']); ?></div>
                <p class="tyl-frame-plinth"><a href="<?php echo esc_url(tyl_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo tyl_intro('standings');
        }
        ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
