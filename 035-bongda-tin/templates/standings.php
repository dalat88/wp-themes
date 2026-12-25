<?php
defined('ABSPATH') || exit;
$ctx = bdtn_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdtn_slug') === '';
get_header();
?>
<div class="bdtn-casing bdtn-gridbox">
    <div class="bdtn-channel">
        <?php echo bdtn_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdtn_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdtn_seo_text('standings', 'short')); ?>
        <nav class="bdtn-roundtags" aria-label="Giải nổi bật">
            <?php foreach (bdtn_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdtn-oval' . ($active ? ' bdtn-can-active' : '') . '" href="' . esc_url(bdtn_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdtn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdtn-oval" aria-disabled="true">' . bdtn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdtn-frame">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdtn_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdtn-frame-frontline bdtn-can-league">
                    <h2><?php echo bdtn_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdtn-chooseone" action="<?php echo esc_url($is_index ? bdtn_url('standings') : bdtn_standings_url($data['league'])); ?>">
                            <label for="bdtn-term">Mùa</label>
                            <select id="bdtn-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDTN_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdtn-frame-core"><?php echo bdtn_tables($data['groups']); ?></div>
                <p class="bdtn-frame-basement"><a href="<?php echo esc_url(bdtn_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdtn_intro('standings');
        }
        ?>
    </div>
    <aside class="bdtn-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
