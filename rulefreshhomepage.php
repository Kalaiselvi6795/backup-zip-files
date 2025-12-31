<?php /* Template Name: homepage */ ?>

<?php get_header(); ?>
    
	  <!--==========================
    Intro Section
  ============================-->
  <section id="intro">

    <div class="intro-text">
		<div class="container-fluid">
			<img src="<?php echo bloginfo('template_url'); ?>/img/intro-carousel/slider5.png" class="img-responsive" />
			<div class="intro-caption">
				<?php get_field('sub_title'); ?> <?php the_field('sub_title'); ?>
			</div>
		</div>
		<!--<img src="img/intro-carousel/home-page-slider.png" class="img-reponsive" />-->
    </div>
   <!-- <div class="intro-text">
		<img src="<?php echo bloginfo('template_url'); ?>/img/intro-carousel/slider.jpg" class="img-reponsive" />
    </div>-->
  </section><!-- #intro -->

  <main id="main">

    <!--==========================
      About Us Section
    ============================-->
    <section id="about" class="section-bg">
		<div class="container-fluid">
			 <div class="row">
				<div class="col-lg-6 about-img">
					<h1>website <span>design</span></h1>
					
					<?php get_field('abttitle'); ?> <?php the_field('abttitle'); ?>
				</div>
				<div class="col-lg-6 content">
					<div class="inner-content text-left"><?php get_field('abouttext'); ?> <?php the_field('abouttext'); ?>
						<p class="col-xs-12 col-sm-12 col-md-8 col-lg-7 para">
						    <?php the_field('demolinktext' , 45); ?></p>
						<p class="col-xs-12 col-sm-12 col-md-8 col-lg-9 para"><?php get_field('inner-content-text2'); ?> <?php the_field('inner-content-text2'); ?></p>
					</div>
				</div>
			</div>
		</div>
    </section><!-- #about -->

    <!--==========================
      office for us section
    ============================-->
    <section id="features" class="section-bg">
		<div class="container-fluid">
			 <div class="row">
			 	<div class="col-lg-6 features-img order-last">
					<?php get_field('inner-content-text3'); ?> <?php the_field('inner-content-text3'); ?>
				</div>
			 	<div class="col-lg-6 content">
					<div class="inner-content text-right rightAlign">
						<?php get_field('featurestext'); ?> <?php the_field('featurestext'); ?>
						    <p class="col-xs-12 col-sm-12 col-md-8 col-lg-8 para"><?php get_field('inner-content-fea1'); ?> <?php the_field('inner-content-fea1'); ?></p>
						    <p class="col-xs-12 col-sm-12 col-md-8 col-lg-8 para"><?php get_field('inner-content-fea2'); ?> <?php the_field('inner-content-fea2'); ?></p>
					</div>
				</div>
			</div>
		</div>
    </section><!-- #office for us -->

    <!--==========================
      help section
    ============================-->
    <section id="helpSec" class="section-bg">
		<div class="container-fluid">
			 <div class="row">
			 	<div class="col-lg-6 features-row">
					<?php get_field('inner-content-fea3'); ?> <?php the_field('inner-content-fea3'); ?>
				</div>
				<div class="col-lg-6 content">
					<div class="inner-content text-right">
						<?php get_field('helptext'); ?> <?php the_field('helptext'); ?>
						<p class="col-xs-12 col-sm-12 col-md-8 col-lg-9 para"><?php get_field('inner-content-help1'); ?> <?php the_field('inner-content-help1'); ?></p>
						<p class="col-xs-12 col-sm-12 col-md-8 col-lg-9 para"><?php get_field('inner-content-help2'); ?> <?php the_field('inner-content-help2'); ?></p>
						<p class="col-xs-12 col-sm-12 col-md-8 col-lg-9 para"><?php get_field('inner-content-help3'); ?> <?php the_field('inner-content-help3'); ?></p>
					</div>
				</div>
				
			</div>
		</div>
	     
    </section><!-- #help -->

    

    <!--==========================
      getintouch section
    ============================-->
    <section id="getintouch" class="section-bg">
		<div class="container-fluid">
			 <div class="row">
			 	<div class="col-lg-6 getTouch order-last">
					<?php get_field('gettouchtext'); ?> <?php the_field('gettouchtext'); ?>
				</div>
			 	<div class="col-lg-6 content">
					<div class="inner-content">
						
							<?php echo do_shortcode('[contact-form-7 id="175" title="formvalidation"]'); ?>
						
					</div>
				</div>
			</div>
		</div>
    </section><!-- #getintouch -->

    

    <!--==========================
      Portfolio Section
    ============================-->
    <section id="portfolio" class="section-bg">
		<div class="container-fluid">
		 <?php $count =1;?>
		 <?php
			  $args = array('posts_per_page'   => -1,'post_type' => 'portfolio','post_status' => 'publish','order' => 'ASC');
			  $posts = get_posts($args);
			
			  foreach($posts as $post){
			  ?>
			  <?php if($count%2 != 0) {?>
			  <div class="row pinkBg">
	 			<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 causeContent">
	 			   <h2><a href="<?php echo get_post_permalink( $post_id ); ?>"  rel="bookmark"> <?php get_field('causecontenttext1'); ?> <?php the_field('causecontenttext1'); ?>
                   
                   </a></h2>
	 			   </div>
				<div class="col-xs-12 col-sm-8 col-md-8 col-lg-8 img-div"><a href="<?php echo get_post_permalink( $post_id ); ?>"><img src="<?php echo bloginfo('template_url'); ?>/img/a-great-cause-img.png" class="img-responsive" /></a></div>
				</div><?php } else {?>
				<div class="row pinkBg secondSec">
					<div class="col-xs-12 col-sm-8 col-md-8 col-lg-8 img-div secondImg"><a href="<?php echo get_post_permalink( $post_id ); ?>"><img src="<?php echo bloginfo('template_url'); ?>/img/our-demo-img.png" class="img-responsive" /></a></div>
					<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 causeContent"> <h2><a href="<?php echo get_post_permalink( $post_id ); ?>" rel="bookmark"> <?php get_field('causecontenttext1'); ?> <?php the_field('causecontenttext1'); ?></a></h2></div>
				</div>
				<?php
			}
			$count++;
			 ?>
				<?php 
		  }
		  ?>
		</div>
    </section><!-- #cause -->


    <!--==========================
      Blog Section
    ============================-->
    <section id="Blog" class="doubleBG">
	<?php $value = get_field( "testing_head", 17 ); echo $value; ?>	
      <div class="container">
	  	<div class="inner-content">
			
			 <?php $count1 =1;?>
		 <?php
			  $args1 = array('posts_per_page'   => 2,'post_type' => 'post','post_status' => 'publish','order' => 'ASC');
			  $posts1 = get_posts($args1);
			  foreach($posts1 as $post1){
			  $post_id= $post1->ID;
			  ?>
			
		<?php if($count1%2 != 0) {?>
			<div class="row align-items-center BlogBox">
				<div class="col-1"></div>
				<div class="col BlogBox-inner">
				<img src="<?php echo bloginfo('template_url'); ?>/img/blog-img-01.png" class="img-responsive" />
				<div class="blog-content yellowBg">
				<div <?php post_class(); ?>>
				<h2 class="headingclr"><a href="<?php echo get_post_permalink( $post_id ); ?>" rel="bookmark"><?php echo $post1->post_title; ?></a></h2>
				<p><?php echo $post1->post_content; ?></p>
				<div class="clear"></div>
				</div>
				</div>
				</div>
				<div class="col-1"></div>
			</div>
				
		<?php } else {?>
			<div class="row align-items-center BlogBox">
				<div class="col-1"></div>
				<div class="col BlogBox-inner">
				  <img src="<?php echo bloginfo('template_url'); ?>/img/blog-img-01.png" class="img-responsive" />
				  <div class="blog-content buleBg">
					<div <?php post_class(); ?>>
					<h2 class="headingclr"><a href="<?php echo get_post_permalink( $post_id ); ?>" rel="bookmark"><?php echo $post1->post_title; ?></a></h2>
					<p><?php echo $post1->post_content; ?></p>
					<div class="clear"></div>
					</div>
				  </div>
				</div>
				<div class="col-1"></div>
			</div>
				
		<?php
			}
			$count1++;
			 ?>
				<?php 
		  }
		  ?>
			
		</div>
      </div>
      <div class="row">
				<div class="col-lg-6 col-sm-6 ml-auto blogBtn"><h3>
				<a href="https://www.rulefresh.com/dev/blog/" class="seeMoreBtn"><?php the_field('seemoretxt' , 17); ?></a>
				</h3></div>
			</div>
    </section><!-- #Blog -->
  </main>
  

<?php get_footer(); ?>