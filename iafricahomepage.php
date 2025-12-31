<?php /* Template Name: homepage */ ?>

<?php get_header(); ?>
<?php wp_head(); ?>
<section id="banner">
		<div class="container">
			<div class="videoDiv">
				<img src="<?php the_field('banner_image'); ?>" class="img-responsive" />
				<div class="videoCaption">
					<div class="h-center">
					<?php the_field('banner_text'); ?>
					<a href="<?php echo esc_url( home_url( '/our-projects' ) ); ?>" class="learnMore">Learn more</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section id="AboutContent" class="section AboutSec">
		<div class="container">
			<div class="AboutInner">
				<?php the_field('our_mission_content'); ?>
			</div>
		</div>
	</section>
	<section id="BlogContent" class="section BlogSec">
		<?php $count =1;?>
			<?php
			$args = array('posts_per_page'   => -1,'post_type' => 'portfolio','post_status' => 'publish','order' => 'ASC');
			$posts = get_posts($args);
			foreach($posts as $post){
			?>
			<?php if($count%2 != 0) { ?>
		<div class="blogPostMain greenBg">
			<div class="container">
				<div class="heading"><h1><a href="<?php echo get_permalink($post->ID); ?>" class="portfoliosection"><?php the_field('portfolio_title'); ?></a></h1></div>
					<div class="BlogContent">
							<h4><?php the_subtitle(); ?></h4>
							<p class="col-xs-6 col-sm-6 col-md-6 col-lg-6"><?php echo $post->post_content; ?></p>
							<?php echo get_the_post_thumbnail($post_id,'large', array('class' => 'blog-post-img')); ?> 
							<div class="clearfix"></div>
							<a href="<?php echo get_permalink($post->ID); ?>" class="btn btn-default learnMoreBtn">Learn more</a>
					</div>
			</div>
		</div>
		
		<div class="blogPostMain orangeBg">
			<div class="container">
				<?php } else { ?>
				<div class="heading"><h1><a href="<?php echo get_permalink($post->ID); ?>" class="portfoliosection"><?php the_field('portfolio_title'); ?></a></h1></div>
					<div class="BlogContent">
							<h4><?php the_subtitle(); ?></h4>
							<p class="col-xs-6 col-sm-6 col-md-6 col-lg-6"><?php echo $post->post_content; ?></p>
							<?php echo get_the_post_thumbnail($post_id,'large', array('class' => 'blog-post-img')); ?> 
							<div class="clearfix"></div>
							<a href="<?php echo get_permalink($post->ID); ?>" class="btn btn-default learnMoreBtn">Learn more</a>
					</div>
			</div>
		</div>
		<?php
			}
			$count++;
			 ?>
			<?php 
		  }
		  ?>	
	</section>
	<div class="jhdbuhsfsdfds">
	<section id="NewsContent" class="section NewSec">
		<div class="container">
			<div class="NewsInner">
				<h2><?php the_field('our_latest_news',5); ?></h2>
				<div class="row">
					<?php
					$args1 = array('posts_per_page'   => 3,'post_type' => 'post','post_status' => 'publish','order' => 'DESC');
					$posts1 = get_posts($args1);
					?>
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
							<div class="newsSecMain greenBg">
								<div class="newsImgDiv">
									<img src="<?php echo get_the_post_thumbnail_url($posts1[2]->ID, 'full'); ?>" class="img-responsive img-full" />
									<div class="newsCaption greenBg">
										<a href="<?php echo get_permalink($posts1[2]->ID); ?>"><h3><?php echo $posts1[2]->post_title; ?></h3></a>
										<p><?php echo $posts1[2]->post_content; ?></p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
							<div class="newsSecMain newsSecMainSmall orangeBg">
								<div class="newsImgDiv">
									<img src="<?php echo get_the_post_thumbnail_url($posts1[1]->ID, 'post-thumbnail'); ?>" class="img-responsive img-full" />
									<div class="newsCaption orangeBg">
										<a href="<?php echo get_permalink($posts1[1]->ID); ?>"><h3><?php echo $posts1[1]->post_title; ?></h3></a>
										<p><?php echo $posts1[1]->post_content; ?></p>
									</div>
								</div>
							</div>
							
							<div class="newsSecMain newsSecMainSmall orangeBg">
								<div class="newsImgDiv">
									<img src="<?php echo get_the_post_thumbnail_url($posts1[0]->ID, 'post-thumbnail'); ?>" class="img-responsive img-full" />
									<div class="newsCaption orangeBg nCapsRht">
										<a href="<?php echo get_permalink($posts1[0]->ID); ?>"><h3><?php echo $posts1[0]->post_title; ?></h3></a>
										<p><?php echo $posts1[0]->post_content; ?></p>
									</div>
								</div>
							</div>
						</div>
				</div>
			</div>
		</div>
	</section>
</div>
	<section id="SupportContent" class="section SupportSec">
		<div class="container">
			<h2><?php the_field('support_us',5); ?></h2>
			<div class="row">
				<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 SupContent">
					<div class="SupportInner greenBg">
						<?php the_field('grant_makers',5); ?>
					</div>
				</div>
				<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 SupContent">
					<div class="SupportInner orangeBg">
						<?php the_field('make_a_donation',5); ?>
					</div>
				</div>
				<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 SupContent">
					<div class="SupportInner greenBg">
						<?php the_field('keep_in_touch',5); ?>
					</div>
				</div>
			</div>
		</div>
	</section>



<?php wp_footer(); ?> 
<?php get_footer(); ?>