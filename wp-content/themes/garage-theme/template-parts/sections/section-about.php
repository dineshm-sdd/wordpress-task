<?php
/**
 * About Section Template Part
 * Hardcoding default fallback content, usually this would come from a specific page ID or customizer.
 */
?>
<section id="about" class="about-section section-padding">
	<div class="container">
		<div class="about-grid">
			<div class="about-image">
				<!-- Placeholder image logic -->
				<img src="<?php echo esc_url( GARAGE_THEME_URI . '/assets/images/about-placeholder.jpg' ); ?>" alt="<?php esc_attr_e( 'About Mirage Garage', 'garage-theme' ); ?>" />
				<div class="experience-badge">
					<span class="years">15+</span>
					<span class="text">Years of Experience</span>
				</div>
			</div>
			<div class="about-content">
				<h4 class="section-subtitle">About Us</h4>
				<h2 class="section-title">Your Trusted Garage Professionals</h2>
				<p>At Mirage Garage, we have been providing top-tier automotive repair and maintenance services for over 15 years. Our team of certified mechanics is dedicated to ensuring your vehicle runs smoothly and safely.</p>
				<ul class="feature-list">
					<li><i class="fas fa-check-circle"></i> Certified Mechanics</li>
					<li><i class="fas fa-check-circle"></i> Fast & Reliable Service</li>
					<li><i class="fas fa-check-circle"></i> Transparent Pricing</li>
					<li><i class="fas fa-check-circle"></i> Modern Diagnostic Equipment</li>
				</ul>
				<a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn-secondary">Read More</a>
			</div>
		</div>
	</div>
</section>
