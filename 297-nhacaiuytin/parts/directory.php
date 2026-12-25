<?php
defined('ABSPATH') || exit;
$ncu_link = ($args['link'] ?? 'league') === 'standings' ? 'ncu_standings_url' : 'ncu_league_url';
$ncu_groups = ncu_by_country($args['leagues'] ?? array());
if (!$ncu_groups) {
    return;
}
?>
<section class="ncu-block ncu-worldlist" data-directory>
    <header class="ncu-block-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="ncu-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo ncu_icon('search'); ?>
            <input type="search" id="ncu-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="ncu-block-content ncu-worldlist-groups">
        <?php foreach ($ncu_groups as $g) : ?>
            <details class="ncu-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo ncu_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($ncu_link($l)); ?>"><?php echo ncu_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="ncu-worldlist-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="ncu-nationbox" data-cpop aria-labelledby="ncu-ctrypop-title">
        <header class="ncu-nationbox-crown">
            <span class="ncu-nationbox-nationflag" data-cpop-flag></span>
            <div><h3 id="ncu-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="ncu-nationbox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="ncu-nationbox-catalog" data-cpop-list></ul>
    </dialog>
</section>
