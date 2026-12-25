<?php
defined('ABSPATH') || exit;
$ctx = gotv_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gotv_slug') === '';
get_header();
?>
<div class="gotv-container gotv-mosaic">
    <div class="gotv-listfeed">
        <?php echo gotv_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gotv_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gotv_seo_text('standings', 'short')); ?>
        <nav class="gotv-lozenges" aria-label="Giải nổi bật">
            <?php foreach (gotv_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gotv-roundtag' . ($active ? ' gotv-as-active' : '') . '" href="' . esc_url(gotv_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gotv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gotv-roundtag" aria-disabled="true">' . gotv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gotv-bay">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gotv_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gotv-bay-crown gotv-as-league">
                    <h2><?php echo gotv_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gotv-dropselect" action="<?php echo esc_url($is_index ? gotv_url('standings') : gotv_standings_url($data['league'])); ?>">
                            <label for="gotv-yearset">Mùa</label>
                            <select id="gotv-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOTV_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gotv-bay-inner"><?php echo gotv_tables($data['groups']); ?></div>
                <p class="gotv-bay-ending"><a href="<?php echo esc_url(gotv_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gotv_intro('standings');
        }
        ?>
    </div>
    <aside class="gotv-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
