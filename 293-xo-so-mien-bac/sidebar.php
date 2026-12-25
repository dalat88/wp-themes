<?php
defined('ABSPATH') || exit;
?>
<aside class="s153-lateral" aria-label="Cột phụ">
    <?php
    echo s153_section('Đọc tiếp', s153_post_grid(s153_posts(5, '', 1), 's153-articles-slim'));
    dynamic_sidebar('s153-lateral');
    ?>
</aside>
