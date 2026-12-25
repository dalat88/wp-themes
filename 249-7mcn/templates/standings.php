<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('mcn_slug') === '';
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', mcn_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], mcn_seo_text('standings', 'short')); ?>
        <nav class="mcn-capsules" aria-label="Giải nổi bật">
            <?php foreach (mcn_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="mcn-tablet' . ($active ? ' mcn-by-active' : '') . '" href="' . esc_url(mcn_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . mcn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="mcn-tablet" aria-disabled="true">' . mcn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="mcn-frame">
            <?php if (is_wp_error($data)) : ?>
                <?php echo mcn_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="mcn-frame-capline mcn-by-league">
                    <h2><?php echo mcn_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="mcn-optmenu" action="<?php echo esc_url($is_index ? mcn_url('standings') : mcn_standings_url($data['league'])); ?>">
                            <label for="mcn-seasonbox">Mùa</label>
                            <select id="mcn-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(MCN_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="mcn-frame-bulk"><?php echo mcn_tables($data['groups']); ?></div>
                <p class="mcn-frame-underside"><a href="<?php echo esc_url(mcn_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo mcn_intro('standings');
        }
        ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
