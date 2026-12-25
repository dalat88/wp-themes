<?php
defined( 'ABSPATH' ) || exit;

function ckgd_tileset( $list, $limit=6, $empty='Chưa có trận phù hợp.' ) {
    if (!$list) {
        echo '<p class="ckgd-quiet">'.esc_html($empty).'</p>';
        return;
    }
    foreach (array_slice($list,0,$limit) as $m) {
        echo '<a class="ckgd-ticket" data-mid="'.(int)$m['id'].'" href="'.esc_url(ckgd_url_match($m)).'">';
        echo '<span class="ckgd-strip">'.esc_html($m['league']['name']).ckgd_status_badge($m,true).'</span>';
        foreach (['home'=>'gh','away'=>'ga'] as $team=>$goals) {
            $t=$m[$team];
            echo '<span class="ckgd-rival">'.ckgd_img($t['logo'],$t['name'],'ckgd-tl',26).'<strong>'.esc_html($t['name']).'</strong><b '.($team==='home'?'data-sh':'data-sa').'>'.(ckgd_has_score($m)?(int)$m[$goals]:'').'</b></span>';
        }
        echo '</a>';
    }
}

function ckgd_headline_game( $m ) {
    if (!$m) {
        echo '<p class="ckgd-quiet">Chưa có dữ liệu trận đấu.</p>';
        return;
    }
    ?>
    <a class="ckgd-pitch" href="<?php echo esc_url(ckgd_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>">
        <div class="ckgd-strip"><?php echo esc_html($m['league']['name']); ?> · <?php echo esc_html(ckgd_date_label($m['date'],true)); ?></div>
        <div class="ckgd-faceoff">
            <?php foreach (['home','away'] as $team) : ?>
                <?php if ('away'===$team) : ?>
                    <div class="ckgd-points"><strong><b data-sh><?php echo ckgd_has_score($m)?(int)$m['gh']:''; ?></b><i><?php echo ckgd_has_score($m)?'–':'VS'; ?></i><b data-sa><?php echo ckgd_has_score($m)?(int)$m['ga']:''; ?></b></strong><?php echo ckgd_status_badge($m); ?></div>
                <?php endif; ?>
                <div class="ckgd-squad"><?php echo ckgd_img($m[$team]['logo'],$m[$team]['name'],'ckgd-tl',68); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong></div>
            <?php endforeach; ?>
        </div>
        <span class="ckgd-open">Chi tiết trận đấu ↗</span>
    </a>
    <?php
}

function ckgd_fixture_list( $list, $title, $more='lich-thi-dau/' ) {
    ?>
    <section class="ckgd-mc">
        <div class="ckgd-mc-h"><h2 class="ckgd-mc-title"><?php echo esc_html($title); ?></h2><label class="ckgd-filter"><input type="search" aria-label="Lọc trận đấu" placeholder="Lọc đội hoặc giải" data-filter></label></div>
        <div class="ckgd-mc-b"><?php echo ckgd_groups_html($list); ?></div>
        <a class="ckgd-allgames" href="<?php echo esc_url(home_url($more)); ?>">Xem tất cả →</a>
    </section>
    <?php
}

function ckgd_competitions( $list, $table=false ) {
    ?>
    <nav class="ckgd-badges" aria-label="Chọn giải đấu">
    <?php foreach($list as $l) : ?>
        <a href="<?php echo esc_url($table?ckgd_url_standings($l):ckgd_url_league($l)); ?>"><?php echo ckgd_img($l['logo'],$l['name'],'ckgd-ll',32,'league'); ?><b><?php echo esc_html($l['name']); ?></b></a>
    <?php endforeach; ?>
    </nav>
    <?php
}

function ckgd_calendar( $start, $end ) {
    $date=new DateTimeImmutable('today',new DateTimeZone('Asia/Ho_Chi_Minh'));
    echo '<nav class="ckgd-daysheet" aria-label="Lịch theo ngày">';
    for ($i=$start;$i<=$end;$i++) {
        $d=$date->modify($i.' days');
        $url=home_url(($i<0?'ket-qua-bong-da/#':'lich-thi-dau/#').$d->format('Y-m-d'));
        echo '<a href="'.esc_url($url).'"'.(!$i?' aria-current="date"':'').'><span>'.esc_html(ckgd_date_label($d->format('Y-m-d'))).'</span><b>'.esc_html($d->format('d/m')).'</b></a>';
    }
    echo '</nav>';
}
