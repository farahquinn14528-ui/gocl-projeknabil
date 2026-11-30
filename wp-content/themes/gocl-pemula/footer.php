<?php
/**
 * Footer tema.
 *
 * @package gocl-pemula
 */
$gocl_is_id = gocl_is_id();
$gocl_footer = $gocl_is_id
	? array(
		'about'    => 'Tentang GOCL',
		'nav'      => 'Panduan Navigasi',
		'products' => 'Produk Kami',
		'contact'  => 'Kontak Kami',
		'body'     => 'GOCL adalah singkatan dari PT Graha Optima Cipta Lestari, perusahaan yang didirikan oleh salah satu orang yang sudah belasan tahun berkecimpung di industri ini dengan background Arsitek.',
		'pages'    => array(
			'Beranda'     => '/id/beranda/',
			'Tentang Kami' => '/id/tentang-kami/',
			'Produk'      => '/id/produk/',
			'Klien'       => '/id/klien/',
			'Portofolio'  => '/id/portofolio/',
			'Kontak'      => '/id/kontak/',
		),
	)
	: array(
		'about'    => 'About GOCL',
		'nav'      => 'Sitemap',
		'products' => 'Our Products',
		'contact'  => 'Contact Us',
		'body'     => 'GOCL is an abbreviation of PT Graha Optima Cipta Lestari, a company founded by someone who has been involved in this industry for dozens of years with an architectural background.',
		'pages'    => array(
			'Home'      => '/',
			'About Us'  => '/about-us/',
			'Products'  => '/products/',
			'Clients'   => '/clients/',
			'Portfolio' => '/portfolio/',
			'Contact'   => '/contact/',
		),
	);
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-cols">
			<div class="footer-col">
				<h3><?php echo esc_html( $gocl_footer['about'] ); ?></h3>
				<p><?php echo esc_html( $gocl_footer['body'] ); ?></p>
			</div>
			<div class="footer-col">
				<h3><?php echo esc_html( $gocl_footer['nav'] ); ?></h3>
				<ul>
					<?php foreach ( $gocl_footer['pages'] as $label => $path ) : ?>
						<li><a href="<?php echo esc_url( home_url( $path ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="footer-col">
				<h3><?php echo esc_html( $gocl_footer['products'] ); ?></h3>
				<ul>
					<li>Polyflor</li>
					<li>Tarkett</li>
					<li>LX Hausys</li>
					<li>Suminoe</li>
					<li>Tandus</li>
					<li>VOX</li>
				</ul>
			</div>
			<div class="footer-col">
				<h3><?php echo esc_html( $gocl_footer['contact'] ); ?></h3>
				<p>Menara 165, Lantai 14, Unit E, Jl. Tb Simatupang No.Kav. 1<br>
				<a href="https://wa.me/6281234898998">+628-1234-8989-98</a><br>
				<a href="mailto:contact@gocl.co.id">contact@gocl.co.id</a><br>
				<a href="https://www.instagram.com/gocl.co.id/">Instagram</a><br>
				<a href="https://wa.me/6281234898998">WhatsApp</a></p>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="wrap">
			<p>Copyright &copy; GOCL | Graha Optima Cipta Lestari. Developed by Siskoala</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
