<?php
defined('ABSPATH') || exit;
$knli_link = ($args['link'] ?? 'league') === 'standings' ? 'knli_standings_url' : 'knli_league_url';
$knli_groups = knli_by_country($args['leagues'] ?? array());
if (!$knli_groups) {
    return;
}
?>
<section class="knli-frame knli-lands" data-directory>
    <header class="knli-frame-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knli-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knli_icon('search'); ?>
            <input type="search" id="knli-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knli-frame-inner knli-lands-groups">
        <?php foreach ($knli_groups as $g) : ?>
            <details class="knli-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knli_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knli_link($l)); ?>"><?php echo knli_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knli-lands-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knli-countrybox" data-cpop aria-labelledby="knli-ctrypop-title">
        <header class="knli-countrybox-lintel">
            <span class="knli-countrybox-nationflag" data-cpop-flag></span>
            <div><h3 id="knli-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knli-countrybox-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knli-countrybox-items" data-cpop-list></ul>
    </dialog>
</section>
