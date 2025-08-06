<?php
/**
 * The header for our theme
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$bootstrap_version = get_theme_mod( 'understrap_bootstrap_version', 'bootstrap4' );
$navbar_type       = get_theme_mod( 'understrap_navbar_type', 'collapse' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    









<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-1SPSPRK1DY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-1SPSPRK1DY');
</script>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	
	<meta name="p:domain_verify" content="e07506ccc0bec9454a383fa660360f67"/>

	<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
	
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js" integrity="sha512-u3fPA7V8qQmhBPNT5quvaXVa1mnnLSXUep5PS1qo5NRzHwG19aHmNJnj1Q8hpA/nBWZtZD4r4AX6YOt5ynLN2g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Questrial&display=swap" rel="stylesheet">
	

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Questrial&family=Shippori+Antique&display=swap" rel="stylesheet">



<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
<meta name="msapplication-TileColor" content="#da532c">
<meta name="theme-color" content="#ffffff">


<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poiret+One&display=swap" rel="stylesheet">


	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> <?php understrap_body_attributes(); ?>>
<?php do_action( 'wp_body_open' ); ?>
<div class="site" id="page">





<div id="top_bar">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 center">
        
                <p id="free_shipping_label"><b>FREE SHIPPING ON ALL ORDERS</b></p>
            </div>
    
        </div>    
    
    </div>
</div>






<div id="top_header">
    <div class="container">
        <div class="row">
        <div class="col-md-4"></div>
            <div class="col-md-4 center" 
            ><a href="https://whimsicalornaments.com" ><img src="<?php bloginfo('template_url'); ?>/images/whimsical-ornaments-logo-2.png" width="400"
                 ></a>
        </div>
        <div class="col-md-4 p-0">
             
             <div class="boxetta">
             <a href="https://whimsicalornaments.com/my-account/" id="my_account_link"><i class="fa-regular fa-user"></i>My account</a> | 
  
           
          
        <a href="https://whimsicalornaments.com/cart/" id="my_account_link"><i class="fa-solid fa-cart-shopping"></i> (<?php echo WC()->cart->get_cart_contents_count() ?> )</a>
       
  </div>
        </div>
    
        </div>
    </div>
</div>





<nav id="kokako" class="kookoo">
  <ul class="container  ul-reset">

    <li class='droppable'>
      <a href='https://whimsicalornaments.com/product-category/ornaments/'>Ornaments</a>
      <div class='mega-menu'>
      	<div class="container p-0 ">

          <ul class="ul-reset">

            <li><a href='https://whimsicalornaments.com/product-category/ornaments/travel/'>Travel</a></li>
            <li><a href='https://whimsicalornaments.com/product-category/ornaments/western/'>Western</a></li>
               <li><a href='https://whimsicalornaments.com/product-category/ornaments/sports/'>Sports</a></li>
                    <li><a href='https://whimsicalornaments.com/product-category/ornaments/beach-nautical/'>Beach & Nautical</a></li>
                   <li><a href='https://whimsicalornaments.com/product-category/ornaments/glass-collection/'>Glass Collection</a></li>
                    <li><a href='https://whimsicalornaments.com/product-category/ornaments/glass-ornaments/'>Glass Ornaments</a></li>
                      <li><a href='https://whimsicalornaments.com/product-category/ornaments/ball-ornaments/'>Ball Ornaments</a></li>

               
               

          </ul><!-- .ul-reset -->


          <ul class="ul-reset">
     
                 <li><a href='https://whimsicalornaments.com/product-category/ornaments/outdoors/'>Outdoors</a></li>
                 
                 <li><a href='https://whimsicalornaments.com/product-category/ornaments/hobbies/'>Hobbies</a></li>
                 <li><a href='https://whimsicalornaments.com/product-category/ornaments/occupations/'>Occupations</a></li>
                               <li><a href='https://whimsicalornaments.com/product-category/ornaments/friends-family/'>Friends & Family</a></li>
                               <li><a href='https://whimsicalornaments.com/product-category/ornaments/families/'>Families</a></li>
                               <li><a href='https://whimsicalornaments.com/product-category/ornaments/animals/'>Animals</a></li>
          </ul>
          
          
        </div><!-- .container -->
      </div><!-- .mega-menu -->
    </li><!-- .droppable -->
    <li class=''>
      <a href='https://whimsicalornaments.com/product-category/santa-claus-figurines/'>Santa & Mrs.Claus Figurines</a>

    </li><!-- .droppable -->

    <li class='droppable'>
      <a href='#'>Nutcrackers</a>
      <div class='mega-menu'>
      	<div class="container p-0">
          <ul class="ul-reset">
            <li><a href='https://whimsicalornaments.com/product-category/nutcrackers/kurt-s-adler-nutcrackers/'>Kurt S. Adler Nutcrackers</a></li>
            <li><a href='https://whimsicalornaments.com/product-category/nutcrackers/steinbach-nutcrackers/'>Steinbach Nutcrackers</a></li>
            <li><a href='https://whimsicalornaments.com/product-category/licensed-nutcrackers/'>Themed Nutcrackers</a></li>
            <li><a href='https://whimsicalornaments.com/product-category/nutcrackers/hollywood-nutcrackers/'>Hollywood Nutcrackers</a></li>
          </ul>
          <ul class="ul-reset">
     
            <li></li>
          </ul>
        </div><!-- .container -->
      </div><!-- .mega-menu -->
    </li><!-- .droppable -->
    
    
    
        <li class='droppable'>
      <a href='#'>Greenery</a>
      <div class='mega-menu'>
      	<div class="container p-0">

          <ul class="ul-reset">
     
                 <li><a href='https://whimsicalornaments.com/product-category/artificial-christmas-trees/'>Artificial Christmas Trees</a></li>
                  <li><a href='https://whimsicalornaments.com/product-category/nutcrackers/garlands/'>Garlands</a></li>
                   <li><a href='https://whimsicalornaments.com/product-category/nutcrackers/wreaths/'>Wreaths</a></li>
                    <li><a href=''>Twigs</a></li>
          </ul>
        </div><!-- .container -->
      </div><!-- .mega-menu -->
    </li><!-- .droppable -->
    
    
    
    
    
        <li class='droppable'>
      <a href='https://whimsicalornaments.com/product-category/treetops/'>Treetops</a>
      <div class='mega-menu'>
      	<div class="container p-0">
          <ul class="ul-reset">
            <li><a href='https://whimsicalornaments.com/product-category/treetops/star-treetops/'>Star Treetops</a></li>
            
            
                            <li><a href='https://whimsicalornaments.com/product-category/treetops/snowflake-treetops/'>Snowflake Treetops</a></li>
                            
                            
            <li><a href='https://whimsicalornaments.com/product-category/treetops/angel-treetops/'>Angel Treetops</a></li>
            

            <li><a href='https://whimsicalornaments.com/product-category/treetops/santa-claus-treetops/'>Santa Claus Treetops</a></li>  
            
            <li><a href='https://whimsicalornaments.com/product-category/treetops/disney-treetops/'>Disney Treetops</a></li>  

          </ul>
          <ul class="ul-reset">
     
            <li></li>
          </ul>
        </div><!-- .container -->
      </div><!-- .mega-menu -->
    </li><!-- .droppable -->
    
    
    
    
    
        
        <li class='droppable'>
      <a href='https://whimsicalornaments.com/product-category/treetops/'>Accessories</a>
      <div class='mega-menu'>
      	<div class="container p-0">
          <ul class="ul-reset">
              <li><a href='https://whimsicalornaments.com/product-category/stockings/'>Stockings</a></li>
            <li><a href='https://whimsicalornaments.com/product-category/stocking-hangers/'>Stocking Hangers</a></li>
            
            <li><a href='https://whimsicalornaments.com/product-category/tree-skirts/'>Tree Skirts</a></li>  
            
            


          </ul>
          <ul class="ul-reset">
     
            <li></li>
          </ul>
        </div><!-- .container -->
      </div><!-- .mega-menu -->
    </li><!-- .droppable -->
    
    
    
    
    
    
    
        <li class='droppable'>
      <a href='https://whimsicalornaments.com/product-category/halloween/'>Halloween</a>
      <div class='mega-menu'>
      	<div class="container p-0 ">

          <ul class="ul-reset">

            <li><a href='https://whimsicalornaments.com/product-category/halloween/halloween-decor/'>Halloween Decor</a></li>

               
               

          </ul><!-- .ul-reset -->


          <ul class="ul-reset">
     

          </ul>
          
          
        </div><!-- .container -->
      </div><!-- .mega-menu -->
    </li><!-- .droppable -->
    
    
    
    
    
    
    
    
    
    
  </ul><!-- .container .ul-reset -->
</nav>







