<?php
defined('ABSPATH') || exit;
$kztg_link = ($args['link'] ?? 'league') === 'standings' ? 'kztg_standings_url' : 'kztg_league_url';
$kztg_groups = kztg_by_country($args['leagues'] ?? array());
if (!$kztg_groups) {
    return;
}
?>
<section class="kztg-pane kztg-countries" data-directory>
    <header class="kztg-pane-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kztg-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kztg_icon('search'); ?>
            <input type="search" id="kztg-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kztg-pane-inner kztg-countries-groups">
        <?php foreach ($kztg_groups as $g) : ?>
            <details class="kztg-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kztg_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kztg_link($l)); ?>"><?php echo kztg_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kztg-countries-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kztg-nationbox" data-cpop aria-labelledby="kztg-ctrypop-title">
        <header class="kztg-nationbox-upperbar">
            <span class="kztg-nationbox-pennant" data-cpop-flag></span>
            <div><h3 id="kztg-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kztg-nationbox-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kztg-nationbox-stack" data-cpop-list></ul>
    </dialog>
</section>
