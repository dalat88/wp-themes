<?php
defined('ABSPATH') || exit;
$ctx = bdli_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdli_slug') === '';
get_header();
?>
<div class="bdli-shellbox bdli-gridbox">
    <div class="bdli-flow">
        <?php echo bdli_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdli_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdli_seo_text('standings', 'short')); ?>
        <nav class="bdli-roundtags" aria-label="Giải nổi bật">
            <?php foreach (bdli_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdli-roundtag' . ($active ? ' bdli-at-active' : '') . '" href="' . esc_url(bdli_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdli_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdli-roundtag" aria-disabled="true">' . bdli_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdli-sheet">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdli_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdli-sheet-masthead bdli-at-league">
                    <h2><?php echo bdli_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdli-chooseone" action="<?php echo esc_url($is_index ? bdli_url('standings') : bdli_standings_url($data['league'])); ?>">
                            <label for="bdli-yearset">Mùa</label>
                            <select id="bdli-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDLI_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdli-sheet-content"><?php echo bdli_tables($data['groups']); ?></div>
                <p class="bdli-sheet-underside"><a href="<?php echo esc_url(bdli_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdli_intro('standings');
        }
        ?>
    </div>
    <aside class="bdli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
