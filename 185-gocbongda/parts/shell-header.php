<?php
defined('ABSPATH') || exit;
?>
<header class="s259-roof">
    <div class="s259-roof-sky">
        <?php echo s259_brand(); ?>
        <svg class="s259-roof-things" viewBox="0 0 520 90" aria-hidden="true"><path d="M20 90V52h58v38M28 52V38h42v14M34 38l15-14 15 14M150 90V20M132 30h36M138 42h24M144 20h12M230 90V64h40v26M238 64V50h8v14M330 90c0-22 10-36 34-40-2 20-12 34-34 40M347 70l-16-20M430 90V46M510 90V46M430 52c26 12 54 12 80 0"/><path class="s259-roof-cloth" d="M442 57h14v22h-14zM462 60h18v16h-18zM486 57h12v24h-12z"/></svg>
        <?php echo s259_menu_button('s259-commands'); ?>
    </div>
    <div class="s259-parapet" id="s259-commands">
        <?php echo s259_nav('main', 's259-parapet-main', 'Menu chính'); ?>
        <?php echo s259_nav('top', 's259-parapet-more', 'Liên kết phụ'); ?>
    </div>
</header>
