<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('ncu_slug') === '';
get_header();
?>
<div class="ncu-shellbox ncu-mosaic">
    <div class="ncu-flow">
        <?php echo ncu_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', ncu_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], ncu_seo_text('standings', 'short')); ?>
        <nav class="ncu-capsules" aria-label="Giải nổi bật">
            <?php foreach (ncu_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="ncu-lozenge' . ($active ? ' ncu-at-active' : '') . '" href="' . esc_url(ncu_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . ncu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="ncu-lozenge" aria-disabled="true">' . ncu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="ncu-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo ncu_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="ncu-block-crown ncu-at-league">
                    <h2><?php echo ncu_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="ncu-pulldown" action="<?php echo esc_url($is_index ? ncu_url('standings') : ncu_standings_url($data['league'])); ?>">
                            <label for="ncu-campaign">Mùa</label>
                            <select id="ncu-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(NCU_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="ncu-block-content"><?php echo ncu_tables($data['groups']); ?></div>
                <p class="ncu-block-bedrock"><a href="<?php echo esc_url(ncu_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo ncu_intro('standings');
        }
        ?>
    </div>
    <aside class="ncu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
