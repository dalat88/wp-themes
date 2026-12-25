<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kna_slug') === '';
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kna_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kna_seo_text('standings', 'short')); ?>
        <nav class="kna-ovals" aria-label="Giải nổi bật">
            <?php foreach (kna_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kna-capsule' . ($active ? ' kna-when-active' : '') . '" href="' . esc_url(kna_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kna_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kna-capsule" aria-disabled="true">' . kna_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kna-sheet">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kna_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kna-sheet-titlebar kna-when-league">
                    <h2><?php echo kna_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kna-selectbox" action="<?php echo esc_url($is_index ? kna_url('standings') : kna_standings_url($data['league'])); ?>">
                            <label for="kna-seasonbox">Mùa</label>
                            <select id="kna-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNA_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kna-sheet-bulk"><?php echo kna_tables($data['groups']); ?></div>
                <p class="kna-sheet-plinth"><a href="<?php echo esc_url(kna_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kna_intro('standings');
        }
        ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
