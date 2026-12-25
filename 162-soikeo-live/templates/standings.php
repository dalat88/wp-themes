<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('sklv_slug') === '';
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', sklv_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], sklv_seo_text('standings', 'short')); ?>
        <nav class="sklv-lozenges" aria-label="Giải nổi bật">
            <?php foreach (sklv_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="sklv-bead' . ($active ? ' sklv-at-active' : '') . '" href="' . esc_url(sklv_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . sklv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="sklv-bead" aria-disabled="true">' . sklv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="sklv-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo sklv_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="sklv-block-crown sklv-at-league">
                    <h2><?php echo sklv_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="sklv-pulldown" action="<?php echo esc_url($is_index ? sklv_url('standings') : sklv_standings_url($data['league'])); ?>">
                            <label for="sklv-cycle">Mùa</label>
                            <select id="sklv-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKLV_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="sklv-block-middle"><?php echo sklv_tables($data['groups']); ?></div>
                <p class="sklv-block-bedrock"><a href="<?php echo esc_url(sklv_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo sklv_intro('standings');
        }
        ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
