<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('tsk_slug') === '';
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', tsk_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], tsk_seo_text('standings', 'short')); ?>
        <nav class="tsk-beads" aria-label="Giải nổi bật">
            <?php foreach (tsk_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="tsk-roundtag' . ($active ? ' tsk-as-active' : '') . '" href="' . esc_url(tsk_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tsk_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="tsk-roundtag" aria-disabled="true">' . tsk_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="tsk-bay">
            <?php if (is_wp_error($data)) : ?>
                <?php echo tsk_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="tsk-bay-crown tsk-as-league">
                    <h2><?php echo tsk_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="tsk-selectbox" action="<?php echo esc_url($is_index ? tsk_url('standings') : tsk_standings_url($data['league'])); ?>">
                            <label for="tsk-seasonbox">Mùa</label>
                            <select id="tsk-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(TSK_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="tsk-bay-content"><?php echo tsk_tables($data['groups']); ?></div>
                <p class="tsk-bay-floor"><a href="<?php echo esc_url(tsk_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo tsk_intro('standings');
        }
        ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
