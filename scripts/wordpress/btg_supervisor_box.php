
/* BTG: ブログ記事の「この記事の監修者」
 * 記事に [監修岩井] か [監修村瀬] を貼ると、その場所に枠が出る（下書き「監修者の枠コピペ用」を参照）。
 * 何も貼らない記事は下に自動で岩井院長（タグ「監修：村瀬」slug: kanshu-murase を付けると村瀬先生）。
 * 公式は子テーマ swell_child、事故ブログは komaki-jiko の functions.php 末尾に貼る（$top だけ違う）。
 */
if ( ! function_exists( 'btg_supervisor_box' ) ) {
	function btg_supervisor_html( $key ) {
		$top  = '__TOP__';
		$img  = 'https://bonetechgroup.github.io/btg-komaki-site/assets/staff/';
		$list = array(
			'iwai'   => array(
				'name'  => '岩井 拓磨',
				'kana'  => 'いわい たくま',
				'role'  => '院長',
				'since' => 2017,
				'bio'   => '整形外科で3年間勤務したのち、2023年4月に<span>BTG整骨院 春日井院</span>へ。2026年4月から<span>BTG接骨院 小牧院の</span><span>院長を務めています。</span>',
			),
			'murase' => array(
				'name'  => '村瀬 将之',
				'kana'  => 'むらせ まさゆき',
				'role'  => '施術者',
				'since' => 2013,
				'bio'   => '接骨院で副院長を経験。2025年4月に<span>いわくら肩甲骨骨盤接骨院へ</span>入社し、2026年4月から<span>BTG接骨院 小牧院に</span><span>在籍しています。</span>',
			),
		);
		$s    = $list[ $key ];
		$fy   = (int) wp_date( 'n' ) >= 4 ? (int) wp_date( 'Y' ) : (int) wp_date( 'Y' ) - 1;
		$nen  = $fy - $s['since'] + 1;
		$url  = $top . '#staff-' . $key;

		ob_start();
		?>
<aside class="btg-sv">
<p class="btg-sv-h">この記事の監修者</p>
<div class="btg-sv-b">
<a class="btg-sv-ph" href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( $img . 'face-' . $key . '.webp' ); ?>" alt="<?php echo esc_attr( $s['name'] ); ?>" width="240" height="240" loading="lazy"></a>
<div class="btg-sv-t">
<p class="btg-sv-n"><a href="<?php echo esc_url( $url ); ?>"><span><?php echo esc_html( $s['name'] ); ?></span><span>（<?php echo esc_html( $s['kana'] ); ?>）</span></a></p>
<p class="btg-sv-m">BTG接骨院 小牧院 <?php echo esc_html( $s['role'] ); ?><br>柔道整復師（国家資格）<br>交通事故専門アドバイザー<br>業界歴<?php echo (int) $nen; ?>年目</p>
</div>
<p class="btg-sv-bio"><?php echo wp_kses( $s['bio'], array( 'span' => array() ) ); ?><a class="btg-sv-more" href="<?php echo esc_url( $url ); ?>">プロフィールを見る →</a></p>
</div>
</aside>
<style>
.btg-sv{margin:40px 0 8px;padding:20px 18px;border:2px solid #bfe9e6;border-radius:16px;background:#f7fcfc;text-align:left;line-height:1.7}
.btg-sv p{margin:0 !important}
.btg-sv .btg-sv-h{font-weight:700;color:#07807b;font-size:14px;margin:0 0 14px !important}
.btg-sv-b{display:grid;grid-template-columns:84px 1fr;gap:12px 14px;align-items:start}
.btg-sv-ph{display:block}
.btg-sv .btg-sv-ph img{display:block;width:84px;height:84px;margin:0;border-radius:50%;object-fit:cover}
.btg-sv .btg-sv-n{font-size:16px;font-weight:700;line-height:1.5;margin:0 0 6px !important}
.btg-sv .btg-sv-n a{color:#07807b;text-decoration:underline;text-underline-offset:3px}
.btg-sv-n span,.btg-sv-bio span{display:inline-block}
.btg-sv .btg-sv-m{font-size:11.5px;color:#5b6b6b;line-height:1.8}
.btg-sv .btg-sv-bio{grid-column:1/-1;font-size:13px;line-height:1.9;color:#2b3a3a;text-wrap:pretty}
.btg-sv .btg-sv-more{display:inline-block;white-space:nowrap;margin-left:.4em;color:#07807b;font-weight:700;text-decoration:underline;text-underline-offset:3px}
@media(min-width:600px){.btg-sv{padding:26px 28px}.btg-sv-b{grid-template-columns:104px 1fr;gap:12px 22px}.btg-sv .btg-sv-ph img{width:104px;height:104px}.btg-sv-ph{grid-row:1/3}.btg-sv .btg-sv-bio{grid-column:2}}
.single-post .l-articleBottom__section.-author{display:none !important}
</style>
		<?php
		$ld = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'WebPage',
			'@id'        => get_permalink(),
			'url'        => get_permalink(),
			'reviewedBy' => array(
				'@type'    => 'Person',
				'@id'      => 'https://sekkotsuin-komaki.com/#staff-' . $key,
				'name'     => $s['name'],
				'jobTitle' => '柔道整復師',
				'url'      => $url,
				'worksFor' => array(
					'@type' => 'MedicalBusiness',
					'name'  => 'BTG接骨院 小牧院',
					'url'   => 'https://sekkotsuin-komaki.com/',
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_UNICODE ) . '</script>';
		return ob_get_clean();
	}

	function btg_supervisor_box( $content ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || post_password_required() ) {
			return $content;
		}
		// 記事内に監修者の枠を貼ってある場合は、自動の枠を足さない
		if ( false !== strpos( $content, 'class="btg-sv"' ) ) {
			return $content;
		}
		return $content . btg_supervisor_html( has_tag( 'kanshu-murase' ) ? 'murase' : 'iwai' );
	}
	add_filter( 'the_content', 'btg_supervisor_box', 20 );

	// 段落に貼った場合は、外側の<p>を外してから枠にする
	add_filter( 'the_content', function ( $content ) {
		$out = preg_replace( '#<p[^>]*>\s*(\[監修(?:岩井|村瀬)\])\s*</p>#u', '$1', $content );
		return null === $out ? $content : $out;
	}, 10 );

	add_shortcode( '監修岩井', function () {
		return btg_supervisor_html( 'iwai' );
	} );
	add_shortcode( '監修村瀬', function () {
		return btg_supervisor_html( 'murase' );
	} );
}
