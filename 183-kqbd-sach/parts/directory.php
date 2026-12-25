<?php
defined('ABSPATH') || exit;
$kzsa_link = ($args['link'] ?? 'league') === 'standings' ? 'kzsa_standings_url' : 'kzsa_league_url';
$kzsa_groups = kzsa_by_country($args['leagues'] ?? array());
if (!$kzsa_groups) {
    return;
}
?>
<section class="kzsa-block kzsa-worldlist" data-directory>
    <header class="kzsa-block-titlebar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzsa-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzsa_icon('search'); ?>
            <input type="search" id="kzsa-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzsa-block-core kzsa-worldlist-groups">
        <?php foreach ($kzsa_groups as $g) : ?>
            <details class="kzsa-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzsa_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzsa_link($l)); ?>"><?php echo kzsa_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzsa-worldlist-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzsa-countrybox" data-cpop aria-labelledby="kzsa-ctrypop-title">
        <header class="kzsa-countrybox-titlebar">
            <span class="kzsa-countrybox-nationflag" data-cpop-flag></span>
            <div><h3 id="kzsa-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzsa-countrybox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzsa-countrybox-series" data-cpop-list></ul>
    </dialog>
</section>
