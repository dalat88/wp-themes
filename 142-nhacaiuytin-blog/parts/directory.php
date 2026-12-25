<?php
defined('ABSPATH') || exit;
$ncb_link = ($args['link'] ?? 'league') === 'standings' ? 'ncb_standings_url' : 'ncb_league_url';
$ncb_groups = ncb_by_country($args['leagues'] ?? array());
if (!$ncb_groups) {
    return;
}
?>
<section class="ncb-unit ncb-worldlist" data-directory>
    <header class="ncb-unit-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="ncb-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo ncb_icon('search'); ?>
            <input type="search" id="ncb-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="ncb-unit-content ncb-worldlist-groups">
        <?php foreach ($ncb_groups as $g) : ?>
            <details class="ncb-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo ncb_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($ncb_link($l)); ?>"><?php echo ncb_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="ncb-worldlist-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="ncb-nationpop" data-cpop aria-labelledby="ncb-ctrypop-title">
        <header class="ncb-nationpop-heading">
            <span class="ncb-nationpop-pennant" data-cpop-flag></span>
            <div><h3 id="ncb-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="ncb-nationpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="ncb-nationpop-stack" data-cpop-list></ul>
    </dialog>
</section>
