<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('tll_slug') === '';
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', tll_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], tll_seo_text('standings', 'short')); ?>
        <nav class="tll-capsules" aria-label="Giải nổi bật">
            <?php foreach (tll_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="tll-oval' . ($active ? ' tll-as-active' : '') . '" href="' . esc_url(tll_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tll_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="tll-oval" aria-disabled="true">' . tll_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="tll-slab">
            <?php if (is_wp_error($data)) : ?>
                <?php echo tll_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="tll-slab-upperbar tll-as-league">
                    <h2><?php echo tll_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="tll-selectbox" action="<?php echo esc_url($is_index ? tll_url('standings') : tll_standings_url($data['league'])); ?>">
                            <label for="tll-annual">Mùa</label>
                            <select id="tll-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(TLL_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="tll-slab-middle"><?php echo tll_tables($data['groups']); ?></div>
                <p class="tll-slab-sole"><a href="<?php echo esc_url(tll_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo tll_intro('standings');
        }
        ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
