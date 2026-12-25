<?php
defined('ABSPATH') || exit;
$ctx = kztg_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kztg_slug') === '';
get_header();
?>
<div class="kztg-shellbox kztg-mesh">
    <div class="kztg-flow">
        <?php echo kztg_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kztg_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kztg_seo_text('standings', 'short')); ?>
        <nav class="kztg-capsules" aria-label="Giải nổi bật">
            <?php foreach (kztg_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kztg-roundtag' . ($active ? ' kztg-as-active' : '') . '" href="' . esc_url(kztg_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kztg_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kztg-roundtag" aria-disabled="true">' . kztg_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kztg-pane">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kztg_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kztg-pane-upperbar kztg-as-league">
                    <h2><?php echo kztg_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kztg-dropselect" action="<?php echo esc_url($is_index ? kztg_url('standings') : kztg_standings_url($data['league'])); ?>">
                            <label for="kztg-campaign">Mùa</label>
                            <select id="kztg-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KZTG_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kztg-pane-inner"><?php echo kztg_tables($data['groups']); ?></div>
                <p class="kztg-pane-bottomline"><a href="<?php echo esc_url(kztg_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kztg_intro('standings');
        }
        ?>
    </div>
    <aside class="kztg-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
