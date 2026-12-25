<?php
defined('ABSPATH') || exit;
$ctx = kngd_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kngd_slug') === '';
get_header();
?>
<div class="kngd-outer kngd-gridbox">
    <div class="kngd-listfeed">
        <?php echo kngd_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kngd_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kngd_seo_text('standings', 'short')); ?>
        <nav class="kngd-tablets" aria-label="Giải nổi bật">
            <?php foreach (kngd_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kngd-tablet' . ($active ? ' kngd-so-active' : '') . '" href="' . esc_url(kngd_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kngd_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kngd-tablet" aria-disabled="true">' . kngd_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kngd-unit">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kngd_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kngd-unit-lintel kngd-so-league">
                    <h2><?php echo kngd_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kngd-pulldown" action="<?php echo esc_url($is_index ? kngd_url('standings') : kngd_standings_url($data['league'])); ?>">
                            <label for="kngd-yearset">Mùa</label>
                            <select id="kngd-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNGD_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kngd-unit-inner"><?php echo kngd_tables($data['groups']); ?></div>
                <p class="kngd-unit-floor"><a href="<?php echo esc_url(kngd_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kngd_intro('standings');
        }
        ?>
    </div>
    <aside class="kngd-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
