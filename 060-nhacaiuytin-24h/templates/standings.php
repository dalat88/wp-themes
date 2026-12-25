<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('nch_slug') === '';
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', nch_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], nch_seo_text('standings', 'short')); ?>
        <nav class="nch-ovals" aria-label="Giải nổi bật">
            <?php foreach (nch_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="nch-capsule' . ($active ? ' nch-be-active' : '') . '" href="' . esc_url(nch_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . nch_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="nch-capsule" aria-disabled="true">' . nch_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="nch-sheet">
            <?php if (is_wp_error($data)) : ?>
                <?php echo nch_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="nch-sheet-lintel nch-be-league">
                    <h2><?php echo nch_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="nch-chooseone" action="<?php echo esc_url($is_index ? nch_url('standings') : nch_standings_url($data['league'])); ?>">
                            <label for="nch-campaign">Mùa</label>
                            <select id="nch-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(NCH_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="nch-sheet-core"><?php echo nch_tables($data['groups']); ?></div>
                <p class="nch-sheet-bottomline"><a href="<?php echo esc_url(nch_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo nch_intro('standings');
        }
        ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
