<?php
defined('ABSPATH') || exit;
$kzcn_link = ($args['link'] ?? 'league') === 'standings' ? 'kzcn_standings_url' : 'kzcn_league_url';
$kzcn_groups = kzcn_by_country($args['leagues'] ?? array());
if (!$kzcn_groups) {
    return;
}
?>
<section class="kzcn-compartment kzcn-nations" data-directory>
    <header class="kzcn-compartment-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzcn-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzcn_icon('search'); ?>
            <input type="search" id="kzcn-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzcn-compartment-inner kzcn-nations-groups">
        <?php foreach ($kzcn_groups as $g) : ?>
            <details class="kzcn-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzcn_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzcn_link($l)); ?>"><?php echo kzcn_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzcn-nations-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzcn-countrybox" data-cpop aria-labelledby="kzcn-ctrypop-title">
        <header class="kzcn-countrybox-heading">
            <span class="kzcn-countrybox-flagpic" data-cpop-flag></span>
            <div><h3 id="kzcn-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzcn-countrybox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzcn-countrybox-catalog" data-cpop-list></ul>
    </dialog>
</section>
