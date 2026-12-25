<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('tnu_slug') === '';
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', tnu_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], tnu_seo_text('standings', 'short')); ?>
        <nav class="tnu-capsules" aria-label="Giải nổi bật">
            <?php foreach (tnu_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="tnu-oval' . ($active ? ' tnu-as-active' : '') . '" href="' . esc_url(tnu_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tnu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="tnu-oval" aria-disabled="true">' . tnu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="tnu-shelf">
            <?php if (is_wp_error($data)) : ?>
                <?php echo tnu_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="tnu-shelf-toprow tnu-as-league">
                    <h2><?php echo tnu_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="tnu-chooseone" action="<?php echo esc_url($is_index ? tnu_url('standings') : tnu_standings_url($data['league'])); ?>">
                            <label for="tnu-yearset">Mùa</label>
                            <select id="tnu-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(TNU_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="tnu-shelf-core"><?php echo tnu_tables($data['groups']); ?></div>
                <p class="tnu-shelf-bottomline"><a href="<?php echo esc_url(tnu_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo tnu_intro('standings');
        }
        ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
