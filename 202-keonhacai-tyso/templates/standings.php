<?php
defined('ABSPATH') || exit;
$ctx = knlv_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knlv_slug') === '';
get_header();
?>
<div class="knlv-container knlv-gridbox">
    <div class="knlv-flow">
        <?php echo knlv_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knlv_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knlv_seo_text('standings', 'short')); ?>
        <nav class="knlv-capsules" aria-label="Giải nổi bật">
            <?php foreach (knlv_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knlv-tablet' . ($active ? ' knlv-so-active' : '') . '" href="' . esc_url(knlv_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knlv-tablet" aria-disabled="true">' . knlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knlv-shelf">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knlv_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knlv-shelf-caption knlv-so-league">
                    <h2><?php echo knlv_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knlv-optmenu" action="<?php echo esc_url($is_index ? knlv_url('standings') : knlv_standings_url($data['league'])); ?>">
                            <label for="knlv-cycle">Mùa</label>
                            <select id="knlv-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNLV_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knlv-shelf-core"><?php echo knlv_tables($data['groups']); ?></div>
                <p class="knlv-shelf-tailend"><a href="<?php echo esc_url(knlv_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knlv_intro('standings');
        }
        ?>
    </div>
    <aside class="knlv-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
