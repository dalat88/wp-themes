<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('xlt_slug') === '';
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', xlt_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], xlt_seo_text('standings', 'short')); ?>
        <nav class="xlt-ovals" aria-label="Giải nổi bật">
            <?php foreach (xlt_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="xlt-lozenge' . ($active ? ' xlt-by-active' : '') . '" href="' . esc_url(xlt_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . xlt_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="xlt-lozenge" aria-disabled="true">' . xlt_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="xlt-shelf">
            <?php if (is_wp_error($data)) : ?>
                <?php echo xlt_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="xlt-shelf-frontline xlt-by-league">
                    <h2><?php echo xlt_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="xlt-dropselect" action="<?php echo esc_url($is_index ? xlt_url('standings') : xlt_standings_url($data['league'])); ?>">
                            <label for="xlt-campaign">Mùa</label>
                            <select id="xlt-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(XLT_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="xlt-shelf-bulk"><?php echo xlt_tables($data['groups']); ?></div>
                <p class="xlt-shelf-tailend"><a href="<?php echo esc_url(xlt_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo xlt_intro('standings');
        }
        ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
