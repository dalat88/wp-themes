<?php
defined('ABSPATH') || exit;
$ctx = kf_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kf_slug') === '';
get_header();
?>
<div class="kf-frame kf-layout">
    <div class="kf-principal">
        <?php echo kf_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kf_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kf_seo_text('standings', 'short')); ?>
        <nav class="kf-keys" aria-label="Giải nổi bật">
            <?php foreach (kf_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kf-key' . ($active ? ' kf-be-active' : '') . '" href="' . esc_url(kf_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kf_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kf-key" aria-disabled="true">' . kf_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kf-container">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kf_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kf-container-masthead kf-be-league">
                    <h2><?php echo kf_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kf-dropselect" action="<?php echo esc_url($is_index ? kf_url('standings') : kf_standings_url($data['league'])); ?>">
                            <label for="kf-cycle">Mùa</label>
                            <select id="kf-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KF_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kf-container-bulk"><?php echo kf_tables($data['groups']); ?></div>
                <p class="kf-container-basement"><a href="<?php echo esc_url(kf_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kf_intro('standings');
        }
        ?>
    </div>
    <aside class="kf-aside"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
