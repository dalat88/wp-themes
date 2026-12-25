<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skkq_slug') === '';
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skkq_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skkq_seo_text('standings', 'short')); ?>
        <nav class="skkq-ovals" aria-label="Giải nổi bật">
            <?php foreach (skkq_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skkq-roundtag' . ($active ? ' skkq-so-active' : '') . '" href="' . esc_url(skkq_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skkq_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skkq-roundtag" aria-disabled="true">' . skkq_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skkq-slab">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skkq_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skkq-slab-masthead skkq-so-league">
                    <h2><?php echo skkq_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skkq-pickmenu" action="<?php echo esc_url($is_index ? skkq_url('standings') : skkq_standings_url($data['league'])); ?>">
                            <label for="skkq-term">Mùa</label>
                            <select id="skkq-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKKQ_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skkq-slab-core"><?php echo skkq_tables($data['groups']); ?></div>
                <p class="skkq-slab-floor"><a href="<?php echo esc_url(skkq_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skkq_intro('standings');
        }
        ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
