<?php
/**
 * Title: LYFD About / Company Profile
 * Slug: lyfd-luxe/home-about
 * Categories: lyfd-luxe
 * Description: Company profile with a 3D photo slider and three brand pillars.
 */
// Slider photos: [file, tag, title, alt]. Add/remove slides by duplicating a slide group in the editor.
$slides = array(
	array( 'lyfd-new-modern-kitchen.webp',    'Full Kitchens',    'Modern Commercial Kitchen',    'Modern stainless steel commercial kitchen with island tables fabricated by LYFD' ),
	array( 'lyfd-new-island-chillers.webp',   'Full Kitchens',    'Island & Upright Chillers',    'Stainless steel island table beside upright chillers' ),
	array( 'lyfd-new-four-burner-range.webp', 'Cooking Stations', 'Four-Burner Range',            'Four-burner range with oven' ),
	array( 'lyfd-new-cabinets-hood.webp',     'Hoods & Exhaust',  'Wall Cabinets with Hood',      'Stainless steel wall cabinets beside an exhaust hood' ),
	array( 'lyfd-new-five-tier-shelving.webp','Full Kitchens',    'Five-Tier Shelving',           'Five-tier stainless steel shelving rack' ),
	array( 'full-kitchen-hall.webp',          'Full Kitchens',    'Complete Kitchen Fit-Out',     'Complete stainless steel commercial kitchen fit-out fabricated by LYFD' ),
	array( 'triple-sink-table.webp',          'Counters & Sinks', 'Triple-Sink Work Table',       'Stainless steel triple-sink work table with shelving' ),
	array( 'three-burner-wok-range.webp',     'Cooking Stations', 'Three-Burner Wok Range',       'Heavy-duty stainless steel three-burner wok range' ),
	array( 'hood-wok-line.webp',              'Hoods & Exhaust',  'Hood & Wok Cooking Line',      'Stainless steel exhaust hood above a wok cooking line' ),
	array( 'counter-heat-lamps.webp',         'Counters & Sinks', 'Counter with Heat Lamps',      'Stainless steel food-service counter with heat lamps' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"about","align":"full","className":"lyfd-section lyfd-about","layout":{"type":"default"}} -->
<section id="about" class="wp-block-group alignfull lyfd-section lyfd-about"><!-- wp:group {"className":"lyfd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group lyfd-wrap"><!-- wp:columns {"verticalAlignment":"center","className":"lyfd-about__cols"} -->
<div class="wp-block-columns are-vertically-aligned-center lyfd-about__cols"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:group {"className":"lyfd-slider lyfd-scroll3d","layout":{"type":"default"}} -->
<div class="wp-block-group lyfd-slider lyfd-scroll3d"><!-- wp:group {"className":"lyfd-slider__track","layout":{"type":"default"}} -->
<div class="wp-block-group lyfd-slider__track">
<?php foreach ( $slides as $sl ) : ?>
<!-- wp:group {"className":"lyfd-slide","layout":{"type":"default"}} -->
<div class="wp-block-group lyfd-slide"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo lyfd_gallery_img( $sl[0] ); ?>" alt="<?php echo esc_attr( $sl[3] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"lyfd-slide__meta","layout":{"type":"default"}} -->
<div class="wp-block-group lyfd-slide__meta"><!-- wp:paragraph {"className":"lyfd-product__tag"} -->
<p class="lyfd-product__tag"><?php echo esc_html( $sl[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lyfd-product__title"} -->
<h3 class="wp-block-heading lyfd-product__title"><?php echo esc_html( $sl[2] ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:paragraph {"className":"lyfd-eyebrow lyfd-reveal"} -->
<p class="lyfd-eyebrow lyfd-reveal">Company Profile</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lyfd-title lyfd-split"} -->
<h2 class="wp-block-heading lyfd-title lyfd-split">Craftsmanship you can see in every weld.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lyfd-lead lyfd-reveal"} -->
<p class="lyfd-lead lyfd-reveal">Registered in April 2010, LYFD Stainless Fabrication and Services is a Davao City manufacturer of stainless steel food counters and kitchen equipment for hotels, restaurants, hospitals, industrial establishments and home use &mdash; from commercial kitchen hoods, ducting systems and blowers to counters, cooking stations and bespoke metal works.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lyfd-reveal"} -->
<p class="lyfd-reveal">We work with restaurants, hotels, commissaries and homeowners to turn a floor plan into a working, easy-to-clean, built-to-last space. Every piece is measured to your layout, welded and finished by skilled fabricators, then delivered and installed on site. Our service covers system design, site survey and estimates, cost analysis and turnkey projects, with strict quality assurance and quality control &mdash; and a commitment to a proudly Philippine-made product.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lyfd-reveal"} -->
<p class="lyfd-reveal"><strong>Our core values:</strong> Philosophy, Excellence, Integrity, Team Work, Loyalty and Concern for People.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="wp-block-buttons lyfd-profile-dl lyfd-reveal"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo lyfd_profile_url(); ?>" download="LYFD-Company-Profile.pdf">Download Company Profile (PDF)</a></div></div>
<!-- /wp:html -->

<!-- wp:html -->
<p class="lyfd-more-docs lyfd-reveal">Also download: <a href="<?php echo lyfd_doc_url( 'LYFD-2D-Brochure.pdf', 'lyfd-2d-brochure' ); ?>" download="LYFD-2D-Brochure.pdf">2D Brochure (PDF)</a> <a href="<?php echo lyfd_doc_url( 'LYFD-Brochure-Front-Page.docx', 'lyfd-brochure-front-page' ); ?>" download="LYFD-Brochure-Front-Page.docx">Brochure Front Page (Word)</a></p>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"lyfd-pillars lyfd-stagger"} -->
<div class="wp-block-columns lyfd-pillars lyfd-stagger"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-lyfd-card lyfd-tilt lyfd-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lyfd-card lyfd-tilt lyfd-reveal"><!-- wp:paragraph {"className":"lyfd-num"} -->
<p class="lyfd-num">01</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lyfd-card__title"} -->
<h3 class="wp-block-heading lyfd-card__title">Precision</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lyfd-card__text"} -->
<p class="lyfd-card__text">Made-to-measure fabrication with clean welds, tight seams and a flawless satin finish.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-lyfd-card lyfd-tilt lyfd-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lyfd-card lyfd-tilt lyfd-reveal"><!-- wp:paragraph {"className":"lyfd-num"} -->
<p class="lyfd-num">02</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lyfd-card__title"} -->
<h3 class="wp-block-heading lyfd-card__title">Durability</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lyfd-card__text"} -->
<p class="lyfd-card__text">Stainless steel built for the heat, moisture and daily demands of professional kitchens.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-lyfd-card lyfd-tilt lyfd-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lyfd-card lyfd-tilt lyfd-reveal"><!-- wp:paragraph {"className":"lyfd-num"} -->
<p class="lyfd-num">03</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lyfd-card__title"} -->
<h3 class="wp-block-heading lyfd-card__title">Full Service</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lyfd-card__text"} -->
<p class="lyfd-card__text">From design and fabrication to delivery and on-site installation &mdash; one team, start to finish.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
