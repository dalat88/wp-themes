<?php
defined('ABSPATH') || exit;
$knp_link = ($args['link'] ?? 'league') === 'standings' ? 'knp_standings_url' : 'knp_league_url';
$knp_groups = knp_by_country($args['leagues'] ?? array());
if (!$knp_groups) {
    return;
}
?>
<section class="knp-section knp-globe" data-directory>
    <header class="knp-section-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knp-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knp_icon('search'); ?>
            <input type="search" id="knp-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knp-section-content knp-globe-groups">
        <?php foreach ($knp_groups as $g) : ?>
            <details class="knp-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knp_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knp_link($l)); ?>"><?php echo knp_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knp-globe-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knp-countrybox" data-cpop aria-labelledby="knp-ctrypop-title">
        <header class="knp-countrybox-capline">
            <span class="knp-countrybox-pennant" data-cpop-flag></span>
            <div><h3 id="knp-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knp-countrybox-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knp-countrybox-lineup" data-cpop-list></ul>
    </dialog>
</section>
