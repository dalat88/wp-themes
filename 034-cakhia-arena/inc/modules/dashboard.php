<?php
defined( 'ABSPATH' ) || exit;

function ckar_tileset( $list, $limit=6, $empty='Chưa có trận phù hợp.' ) {
    if (!$list) {
        echo '<p class="ckar-quiet">'.esc_html($empty).'</p>';
        return;
    }
    foreach (array_slice($list,0,$limit) as $m) {
        echo '<a class="ckar-ticket" data-mid="'.(int)$m['id'].'" href="'.esc_url(ckar_url_match($m)).'">';
        echo '<span class="ckar-strip">'.esc_html($m['league']['name']).ckar_status_badge($m,true).'</span>';
        foreach (['home'=>'gh','away'=>'ga'] as $team=>$goals) {
            $t=$m[$team];
            echo '<span class="ckar-rival">'.ckar_img($t['logo'],$t['name'],'ckar-tl',26).'<strong>'.esc_html($t['name']).'</strong><b '.($team==='home'?'data-sh':'data-sa').'>'.(ckar_has_score($m)?(int)$m[$goals]:'').'</b></span>';
        }
        echo '</a>';
    }
}

function ckar_headline_game( $m ) {
    if (!$m) {
        echo '<p class="ckar-quiet">Chưa có dữ liệu trận đấu.</p>';
        return;
    }
    ?>
    <a class="ckar-pitch" href="<?php echo esc_url(ckar_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>">
        <div class="ckar-strip"><?php echo esc_html($m['league']['name']); ?> · <?php echo esc_html(ckar_date_label($m['date'],true)); ?></div>
        <div class="ckar-faceoff">
            <?php foreach (['home','away'] as $team) : ?>
                <?php if ('away'===$team) : ?>
                    <div class="ckar-points"><strong><b data-sh><?php echo ckar_has_score($m)?(int)$m['gh']:''; ?></b><i><?php echo ckar_has_score($m)?'–':'VS'; ?></i><b data-sa><?php echo ckar_has_score($m)?(int)$m['ga']:''; ?></b></strong><?php echo ckar_status_badge($m); ?></div>
                <?php endif; ?>
                <div class="ckar-squad"><?php echo ckar_img($m[$team]['logo'],$m[$team]['name'],'ckar-tl',68); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong></div>
            <?php endforeach; ?>
        </div>
        <span class="ckar-open">Chi tiết trận đấu ↗</span>
    </a>
    <?php
}

function ckar_fixture_list( $list, $title, $more='lich-thi-dau/' ) {
    ?>
    <section class="ckar-mc">
        <div class="ckar-mc-h"><h2 class="ckar-mc-title"><?php echo esc_html($title); ?></h2><label class="ckar-filter"><input type="search" aria-label="Lọc trận đấu" placeholder="Lọc đội hoặc giải" data-filter></label></div>
        <div class="ckar-mc-b"><?php echo ckar_groups_html($list); ?></div>
        <a class="ckar-allgames" href="<?php echo esc_url(home_url($more)); ?>">Xem tất cả →</a>
    </section>
    <?php
}

function ckar_competitions( $list, $table=false ) {
    ?>
    <nav class="ckar-badges" aria-label="Chọn giải đấu">
    <?php foreach($list as $l) : ?>
        <a href="<?php echo esc_url($table?ckar_url_standings($l):ckar_url_league($l)); ?>"><?php echo ckar_img($l['logo'],$l['name'],'ckar-ll',32,'league'); ?><b><?php echo esc_html($l['name']); ?></b></a>
    <?php endforeach; ?>
    </nav>
    <?php
}

function ckar_calendar( $start, $end ) {
    $date=new DateTimeImmutable('today',new DateTimeZone('Asia/Ho_Chi_Minh'));
    echo '<nav class="ckar-daysheet" aria-label="Lịch theo ngày">';
    for ($i=$start;$i<=$end;$i++) {
        $d=$date->modify($i.' days');
        $url=home_url(($i<0?'ket-qua-bong-da/#':'lich-thi-dau/#').$d->format('Y-m-d'));
        echo '<a href="'.esc_url($url).'"'.(!$i?' aria-current="date"':'').'><span>'.esc_html(ckar_date_label($d->format('Y-m-d'))).'</span><b>'.esc_html($d->format('d/m')).'</b></a>';
    }
    echo '</nav>';
}
