<?php /* Template Name: custom_homepage */ ?>

<?php

get_header();


?>


<div id="white_bg">















<div class="container ">
    <div class="row">
        <div class="col-lg-12 p-0">

            <img src="<?php bloginfo('template_url'); ?>/images/early-fall-winter-uo-to-50-percent-off-ad-banner.png">
        </div>

    </div>
</div>













<div class="container ">
    <div class="row">
        <div class="col-lg-12 p-0">

<?php echo do_shortcode('[woocatslider id="14881"]'); ?>
        </div>

    </div>
</div>














<div class="container ">
    <div class="row">
        <div class="col-lg-12 p-0">
            <h4>New items</h4>
             <hr id="red_hr">
            <?php echo do_shortcode('[products limit="5" columns="5" orderby="id" order="DESC" visibility="visible"]'); ?>
        </div>

    </div>
</div>












<div class="container">
    <div class="row">
        <div class="col-lg-12 p-0">
            <h4>Featured products</h4>
             <hr id="red_hr">
            <?php echo do_shortcode('[products limit="5" columns="5" visibility="featured" ]'); ?>
        </div>

    </div>
</div>









<div class="container">
    <div class="row">
        <div class="col-lg-12 p-0">
            <h4>Bestsellers</h4>
            <hr id="red_hr">
            <?php echo do_shortcode('[products limit="5" columns="5" best_selling="true" ]'); ?>
        </div>

    </div>
</div>







</div>


<?php

get_footer();

?>