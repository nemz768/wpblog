



<?php get_header();?>
<?php get_template_part('/template-parts/breadcrumbs');?>


<section class="post_blog_bg primary-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
			
        	<div class="col-md-8">
<?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post();?>
               <article class="blog_post">
               					<h4> <a href="<?php the_permalink();?>"> <?php the_title();?> </a> </h4>

               						<div class="blog_category">
               							<ul>
               								<li> <?php the_category(', ');?></li>
               								<li> <a href="#">Fresh releases </a> </li>
               							</ul>
               						</div>

               						<div class="blog_text">
               							<ul>
               								<li> | </li>
               								<li> Post By :  <?php the_author_posts_link(); ?>  </li>
               								<li> | </li>
               								<li>  On : <?php the_time('j F Y'); ?> </li>
               							</ul>
               						</div>

               						<div class="blog_post_img">
               							<?php the_post_thumbnail(); ?>
               						</div>

               						<p> Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. </p>

               						<a href="<?php the_permalink();?>"> Continue reading <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>


               				</article>
                <?php endwhile; ?>
                <?php endif;?>

				
				<div class="next_page">
                    <?wpblog_pagination()?>
          			<ul class="page-numbers">
						<li><span class="page-numbers current">1</span></li>
						<li><a href="#" class="page-numbers">2</a></li>
						<li><a href="#" class="page-numbers">3</a></li>
						<li><a href="#" class="page-numbers">4</a></li>
						<li><a href="#" class="next page-numbers">Next!!!</a></li>
					</ul>
       			 </div>
			
			</div>	
			
            <?php get_sidebar()?>
				
			</div>
		</div>
	</div>
</section>


<?php get_footer()?>
