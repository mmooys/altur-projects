</main>
<footer class="alt-footer" id="contact">
	<?php
	$altur_addr = '14A, Jalan 7/23e, Taman Danau Kota, 53300 Kuala Lumpur, Wilayah Persekutuan Kuala Lumpur, Malaysia';
	$altur_q    = rawurlencode( $altur_addr );
	?>
	<div class="alt-wrap alt-map">
		<div class="alt-map__info">
			<h4><?php echo esc_html( altur_t( 'Visit us', 'زورونا' ) ); ?></h4>
			<p><?php echo esc_html( $altur_addr ); ?></p>
			<a class="alt-map__btn" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo $altur_q; ?>"><?php echo esc_html( altur_t( 'Get Directions', 'احصل على الاتجاهات' ) ); ?></a>
		</div>
		<iframe class="alt-map__frame" title="AL TUR location" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?php echo $altur_q; ?>&amp;output=embed"></iframe>
	</div>
	<div class="alt-wrap alt-footer__grid">
		<div>
			<img src="<?php echo esc_url( ALTUR_URI . '/assets/img/logo.png' ); ?>" alt="AL TUR" width="64" height="64">
			<p><?php echo esc_html( altur_t( 'Premium dates, nuts, oils and pantry essentials, curated with care.', 'تمور ومكسرات وزيوت ومؤن فاخرة، منتقاة بعناية.' ) ); ?></p>
		</div>
		<div>
			<h4><?php echo esc_html( altur_t( 'Contact', 'تواصل معنا' ) ); ?></h4>
			<a data-track="whatsapp" target="_blank" rel="noopener" href="<?php echo esc_url( altur_wa_link() ); ?>">WhatsApp: +<?php echo esc_html( altur_opt( 'altur_whatsapp' ) ); ?></a>
			<a target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo $altur_q; ?>"><?php echo esc_html( altur_t( 'Kuala Lumpur, Malaysia', 'كوالالمبور، ماليزيا' ) ); ?></a>
		</div>
		<div>
			<h4><?php echo esc_html( altur_t( 'Follow', 'تابعنا' ) ); ?></h4>
			<?php foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok' ) as $k => $n ) :
				$u = altur_opt( 'altur_' . $k ); if ( $u ) : ?>
				<a target="_blank" rel="noopener" href="<?php echo esc_url( $u ); ?>"><?php echo esc_html( $n ); ?></a>
			<?php endif; endforeach; ?>
		</div>
	</div>
	<div class="alt-copy">© <?php echo esc_html( gmdate( 'Y' ) ); ?> AL TUR</div>
</footer>
<a class="alt-wa-float" data-track="whatsapp" target="_blank" rel="noopener" href="<?php echo esc_url( altur_wa_link() ); ?>" aria-label="WhatsApp">
	<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 01-12.6 7.4L3 20.500l1.700-5A8.500 8.500 0 1121 11.500z"/></svg>
</a>
<div class="alt-consent" hidden>
	<p><?php echo esc_html( altur_t( 'We use cookies for analytics and marketing to improve your experience.', 'نستخدم ملفات تعريف الارتباط للتحليلات والتسويق لتحسين تجربتك.' ) ); ?></p>
	<button data-consent="yes"><?php echo esc_html( altur_t( 'Accept', 'موافق' ) ); ?></button>
	<button data-consent="no" class="ghost"><?php echo esc_html( altur_t( 'Decline', 'رفض' ) ); ?></button>
</div>
<?php wp_footer(); ?>
</body>
</html>
