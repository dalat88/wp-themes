<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skmw_slug') === '';
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skmw_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skmw_seo_text('standings', 'short')); ?>
        <nav class="skmw-lozenges" aria-label="Giải nổi bật">
            <?php foreach (skmw_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skmw-bead' . ($active ? ' skmw-sta-active' : '') . '" href="' . esc_url(skmw_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skmw_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skmw-bead" aria-disabled="true">' . skmw_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skmw-frame">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skmw_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skmw-frame-toprow skmw-sta-league">
                    <h2><?php echo skmw_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skmw-dropselect" action="<?php echo esc_url($is_index ? skmw_url('standings') : skmw_standings_url($data['league'])); ?>">
                            <label for="skmw-cycle">Mùa</label>
                            <select id="skmw-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKMW_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skmw-frame-middle"><?php echo skmw_tables($data['groups']); ?></div>
                <p class="skmw-frame-basement"><a href="<?php echo esc_url(skmw_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skmw_intro('standings');
        }
        ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
