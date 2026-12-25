<?php
defined('ABSPATH') || exit;
$nct_link = ($args['link'] ?? 'league') === 'standings' ? 'nct_standings_url' : 'nct_league_url';
$nct_groups = nct_by_country($args['leagues'] ?? array());
if (!$nct_groups) {
    return;
}
?>
<section class="nct-module nct-nations" data-directory>
    <header class="nct-module-caption">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="nct-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo nct_icon('search'); ?>
            <input type="search" id="nct-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="nct-module-content nct-nations-groups">
        <?php foreach ($nct_groups as $g) : ?>
            <details class="nct-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo nct_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($nct_link($l)); ?>"><?php echo nct_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="nct-nations-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="nct-countrybox" data-cpop aria-labelledby="nct-ctrypop-title">
        <header class="nct-countrybox-caption">
            <span class="nct-countrybox-nationflag" data-cpop-flag></span>
            <div><h3 id="nct-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="nct-countrybox-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="nct-countrybox-roster" data-cpop-list></ul>
    </dialog>
</section>
