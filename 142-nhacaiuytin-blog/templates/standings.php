<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('ncb_slug') === '';
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', ncb_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], ncb_seo_text('standings', 'short')); ?>
        <nav class="ncb-beads" aria-label="Giải nổi bật">
            <?php foreach (ncb_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="ncb-roundtag' . ($active ? ' ncb-so-active' : '') . '" href="' . esc_url(ncb_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . ncb_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="ncb-roundtag" aria-disabled="true">' . ncb_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="ncb-unit">
            <?php if (is_wp_error($data)) : ?>
                <?php echo ncb_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="ncb-unit-heading ncb-so-league">
                    <h2><?php echo ncb_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="ncb-optmenu" action="<?php echo esc_url($is_index ? ncb_url('standings') : ncb_standings_url($data['league'])); ?>">
                            <label for="ncb-cycle">Mùa</label>
                            <select id="ncb-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(NCB_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="ncb-unit-content"><?php echo ncb_tables($data['groups']); ?></div>
                <p class="ncb-unit-ground"><a href="<?php echo esc_url(ncb_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo ncb_intro('standings');
        }
        ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
