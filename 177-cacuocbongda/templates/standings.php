<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('ccb_slug') === '';
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', ccb_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], ccb_seo_text('standings', 'short')); ?>
        <nav class="ccb-capsules" aria-label="Giải nổi bật">
            <?php foreach (ccb_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="ccb-oval' . ($active ? ' ccb-at-active' : '') . '" href="' . esc_url(ccb_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . ccb_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="ccb-oval" aria-disabled="true">' . ccb_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="ccb-pane">
            <?php if (is_wp_error($data)) : ?>
                <?php echo ccb_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="ccb-pane-lintel ccb-at-league">
                    <h2><?php echo ccb_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="ccb-selectbox" action="<?php echo esc_url($is_index ? ccb_url('standings') : ccb_standings_url($data['league'])); ?>">
                            <label for="ccb-annual">Mùa</label>
                            <select id="ccb-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(CCB_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="ccb-pane-bulk"><?php echo ccb_tables($data['groups']); ?></div>
                <p class="ccb-pane-ending"><a href="<?php echo esc_url(ccb_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo ccb_intro('standings');
        }
        ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
