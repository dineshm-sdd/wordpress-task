<?php
/**
 * Services Section Template Part
 */
?>
<section id="services" class="services-section section-padding bg-light">
	<div class="container">
		<div class="section-heading text-center">
			<h4 class="section-subtitle">What We Do</h4>
			<h2 class="section-title">Our Premium Services</h2>
		</div>
		
		<div class="services-grid">
			<?php
			$args = array(
				'post_type'      => 'services',
				'posts_per_page' => 6,
			);
			$services_query = new WP_Query( $args );

			if ( $services_query->have_posts() ) :
				while ( $services_query->have_posts() ) : $services_query->the_post();
					$icon = get_post_meta( get_the_ID(), '_service_icon', true ) ?: 'fas fa-cogs';
					$short_desc = get_post_meta( get_the_ID(), '_service_short_desc', true ) ?: wp_trim_words( get_the_excerpt(), 15 );
					?>
					<div class="service-card">
						<div class="service-icon">
							<i class="<?php echo esc_attr( $icon ); ?>"></i>
						</div>
						<h3 class="service-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="service-desc"><?php echo esc_html( $short_desc ); ?></p>
						<a href="<?php the_permalink(); ?>" class="service-link">Read More <i class="fas fa-arrow-right"></i></a>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				echo '<p>No services found.</p>';
			endif;
			?>
		</div>
	</div>
</section>
