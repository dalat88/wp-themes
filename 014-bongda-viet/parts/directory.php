<?php
defined('ABSPATH') || exit;
$bdvn_link = ($args['link'] ?? 'league') === 'standings' ? 'bdvn_standings_url' : 'bdvn_league_url';
$bdvn_groups = bdvn_by_country($args['leagues'] ?? array());
if (!$bdvn_groups) {
    return;
}
?>
<section class="bdvn-slab bdvn-nations" data-directory>
    <header class="bdvn-slab-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdvn-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdvn_icon('search'); ?>
            <input type="search" id="bdvn-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdvn-slab-content bdvn-nations-groups">
        <?php foreach ($bdvn_groups as $g) : ?>
            <details class="bdvn-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdvn_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdvn_link($l)); ?>"><?php echo bdvn_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdvn-nations-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdvn-nationpop" data-cpop aria-labelledby="bdvn-ctrypop-title">
        <header class="bdvn-nationpop-capline">
            <span class="bdvn-nationpop-pennant" data-cpop-flag></span>
            <div><h3 id="bdvn-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdvn-nationpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdvn-nationpop-stack" data-cpop-list></ul>
    </dialog>
</section>
