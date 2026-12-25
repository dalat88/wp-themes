<?php
defined('ABSPATH') || exit;
?>
<aside class="s199-lateral" aria-label="Cột phụ">
    <?php
    echo s199_section('Đọc tiếp', s199_post_grid(s199_posts(5, '', 1), 's199-postlist-slim'));
    dynamic_sidebar('s199-lateral');
    ?>
</aside>
