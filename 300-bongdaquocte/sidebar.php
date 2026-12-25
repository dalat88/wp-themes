<?php
defined('ABSPATH') || exit;
?>
<aside class="s258-wing" aria-label="Cột phụ">
    <?php
    echo s258_section('Đọc tiếp', s258_post_grid(s258_posts(5, '', 1), 's258-newslist-slim'));
    dynamic_sidebar('s258-wing');
    ?>
</aside>
