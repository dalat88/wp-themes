<?php
defined('ABSPATH') || exit;
$mcn_link = ($args['link'] ?? 'league') === 'standings' ? 'mcn_standings_url' : 'mcn_league_url';
$mcn_groups = mcn_by_country($args['leagues'] ?? array());
if (!$mcn_groups) {
    return;
}
?>
<section class="mcn-frame mcn-globe" data-directory>
    <header class="mcn-frame-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="mcn-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo mcn_icon('search'); ?>
            <input type="search" id="mcn-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="mcn-frame-bulk mcn-globe-groups">
        <?php foreach ($mcn_groups as $g) : ?>
            <details class="mcn-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo mcn_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($mcn_link($l)); ?>"><?php echo mcn_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="mcn-globe-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="mcn-countrybox" data-cpop aria-labelledby="mcn-ctrypop-title">
        <header class="mcn-countrybox-capline">
            <span class="mcn-countrybox-standard" data-cpop-flag></span>
            <div><h3 id="mcn-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="mcn-countrybox-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="mcn-countrybox-lineup" data-cpop-list></ul>
    </dialog>
</section>
