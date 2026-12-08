
/* BTG: ブログ記事の「監修」表示（2段セット）
 * ① [監修ライン岩井] / [監修ライン村瀬] … 記事のいちばん上に入れる1行（この記事の監修：〇〇）
 * ② [監修岩井] / [監修村瀬]          … 記事の最後に入れる枠（監修者の顔写真・院の紹介・院情報・予約ボタン）
 * どちらも、ブロックエディタの「パターン → マイパターン」から入れる（中身は上のショートコード1行）。
 * ②を貼らない記事は、記事の最後に自動で岩井院長の②が出る。①に村瀬を貼った記事は自動分も村瀬になる。
 *   タグ「監修：村瀬」（slug: kanshu-murase）を付けても、自動分が村瀬になる。
 * 院の情報（住所・電話・時間など）を変えるときは、btg_supervisor_html の $c を直す（全記事に反映）。
 * 公式は子テーマ swell_child、事故ブログは komaki-jiko の functions.php 末尾に貼る（$top だけ違う）。
 */
if ( ! function_exists( 'btg_supervisor_box' ) ) {
	function btg_supervisor_staff( $key ) {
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
		return $list[ $key ];
	}

	// ①の見た目
	function btg_supervisor_line_css() {
		return '<style>
.btg-sv-line{margin:0 0 22px !important;padding:8px 12px;border-left:4px solid #07807b;background:#f7fcfc;font-size:13px !important;line-height:1.8;text-align:left;color:#2b3a3a}
.btg-sv-line span{display:inline-block}
.btg-sv-line a{color:#07807b;font-weight:700;text-decoration:underline;text-underline-offset:3px}
</style>';
	}

	// ②の見た目
	function btg_supervisor_css() {
		return '<style>
.btg-sv{margin:40px 0 8px;padding:20px 18px;border:2px solid #bfe9e6;border-radius:16px;background:#f7fcfc;text-align:left;line-height:1.7}
.btg-sv p{margin:0 !important}
.btg-sv .btg-sv-h{font-weight:700;color:#07807b;font-size:14px;margin:0 0 14px !important}
.btg-sv-b{display:grid;grid-template-columns:84px 1fr;gap:12px 14px;align-items:start}
.btg-sv-ph{display:block}
.btg-sv .btg-sv-ph img{display:block;width:84px;height:84px;margin:0;border-radius:50%;object-fit:cover}
.btg-sv .btg-sv-n{font-size:16px;font-weight:700;line-height:1.5;margin:0 0 6px !important}
.btg-sv .btg-sv-n a{color:#07807b;text-decoration:underline;text-underline-offset:3px}
.btg-sv-n span,.btg-sv-bio span,.btg-sv-ci span,.btg-sv-d span,.btg-sv-dt span,.btg-sv-note span{display:inline-block}
.btg-sv-dt span{margin-right:1em}
.btg-sv .btg-sv-m{font-size:11.5px;color:#5b6b6b;line-height:1.8}
.btg-sv .btg-sv-bio{grid-column:1/-1;font-size:13px;line-height:1.9;color:#2b3a3a;text-wrap:pretty}
.btg-sv .btg-sv-more{display:inline-block;white-space:nowrap;margin-left:.4em;color:#07807b;font-weight:700;text-decoration:underline;text-underline-offset:3px}
.btg-sv-c{margin-top:18px;padding-top:16px;border-top:1px dashed #9fd8d4}
.btg-sv .btg-sv-cn{font-size:14px;font-weight:700;color:#20313a;margin:0 0 6px !important}
.btg-sv .btg-sv-ci{font-size:13px;line-height:1.9;color:#2b3a3a;text-wrap:pretty}
.btg-sv .btg-sv-d{margin:12px 0 0;padding:0;font-size:12.5px;line-height:1.8}
.btg-sv .btg-sv-d>div{display:grid;grid-template-columns:4.8em 1fr;gap:0 8px;margin:0;padding:7px 0;border-top:1px solid #d6eeec}
.btg-sv .btg-sv-d dt{margin:0;font-weight:700;color:#07807b}
.btg-sv .btg-sv-d dd{margin:0;color:#2b3a3a}
.btg-sv .btg-sv-d a{color:#07807b;text-decoration:underline;text-underline-offset:3px}
.btg-sv .btg-sv-bt{display:flex;flex-wrap:wrap;gap:8px;margin:14px 0 0 !important}
.btg-sv .btg-sv-bt a{flex:1 1 140px;display:block;text-align:center;white-space:nowrap;padding:11px 10px;border-radius:999px;border:2px solid #07807b;background:#07807b;color:#fff;font-size:14px;font-weight:700;line-height:1.4;text-decoration:none}
.btg-sv .btg-sv-bt a.tel{background:#fff;color:#07807b}
.btg-sv .btg-sv-dt{margin:14px 0 0 !important;font-size:11.5px;color:#5b6b6b;line-height:1.8}
.btg-sv .btg-sv-note{margin:4px 0 0 !important;font-size:11.5px;color:#5b6b6b;line-height:1.8;text-wrap:pretty}
@media(min-width:600px){.btg-sv{padding:26px 28px}.btg-sv-b{grid-template-columns:104px 1fr;gap:12px 22px}.btg-sv .btg-sv-ph img{width:104px;height:104px}.btg-sv-ph{grid-row:1/3}.btg-sv .btg-sv-bio{grid-column:2}.btg-sv .btg-sv-d>div{grid-template-columns:6em 1fr}}
.single-post .l-articleBottom__section.-author{display:none !important}
</style>';
	}

	// ① 記事のいちばん上の1行
	function btg_supervisor_line( $key ) {
		$top = '__TOP__';
		$s   = btg_supervisor_staff( $key );
		$url = $top . '#staff-' . $key;
		return btg_supervisor_line_css() . '<p class="btg-sv-line" data-sv="' . esc_attr( $key ) . '"><span>この記事の監修：</span><span><a href="' . esc_url( $url ) . '">' . esc_html( $s['role'] . ' ' . $s['name'] ) . '</a></span><span>（柔道整復師・国家資格）</span></p>';
	}

	// ② 記事の最後の枠（監修者＋院の紹介＋院情報＋予約）
	function btg_supervisor_html( $key ) {
		$top  = '__TOP__';
		$jiko = ( false !== strpos( $top, '//jiko.' ) );
		$img  = 'https://bonetechgroup.github.io/btg-komaki-site/assets/staff/';
		$s    = btg_supervisor_staff( $key );
		$fy   = (int) wp_date( 'n' ) >= 4 ? (int) wp_date( 'Y' ) : (int) wp_date( 'Y' ) - 1;
		$nen  = $fy - $s['since'] + 1;
		$url  = $top . '#staff-' . $key;

		// 院の情報（ここを直すと全記事に反映される）
		$c = array(
			'name'    => 'BTG接骨院 小牧院',
			'zip'     => '485-0058',
			'addr1'   => '愛知県小牧市小木1丁目112',
			'addr2'   => 'プローグ小木Ⅱ 1階',
			'tel'     => '0568-90-1841',
			'tel_n'   => '+81-568-90-1841',
			'line'    => $jiko ? 'https://lin.ee/XPgv3I6' : 'https://lin.ee/XQNXiXQ',
			'map'     => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'BTG接骨院 小牧院 愛知県小牧市小木1丁目112' ),
		);
		if ( $jiko ) {
			$intro = '小牧市小木にある、交通事故によるケガ（むち打ちなど）のご相談を中心にした接骨院です。国家資格の柔道整復師が、事故の状況やお体の状態をうかがいながらサポートします。自賠責保険が適用される場合は、窓口負担0円で施術を受けられます。';
			$yoyaku = '<span>LINE・お電話から</span> <span>予約優先制（空きがあれば当日も可）</span>';
		} else {
			$intro = '小牧市小木にある接骨院です。国家資格の柔道整復師が、肩こり・腰痛・骨盤や姿勢のお悩みから、交通事故によるむち打ちなどのケガまで、お体の状態に合わせてサポートします。';
			$yoyaku = '<span>LINE・WEB・お電話から</span> <span>予約優先制（空きがあれば当日も可）</span>';
		}
		$pub = get_the_date( 'Y年n月j日' );
		$mod = get_the_modified_date( 'Y年n月j日' );

		ob_start();
		echo btg_supervisor_css(); // phpcs:ignore WordPress.Security.EscapeOutput
		?>
<aside class="btg-sv" data-sv="<?php echo esc_attr( $key ); ?>">
<p class="btg-sv-h">この記事の監修・情報発信について</p>
<div class="btg-sv-b">
<a class="btg-sv-ph" href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( $img . 'face-' . $key . '.webp' ); ?>" alt="<?php echo esc_attr( $s['name'] ); ?>" width="240" height="240" loading="lazy"></a>
<div class="btg-sv-t">
<p class="btg-sv-n"><a href="<?php echo esc_url( $url ); ?>"><span><?php echo esc_html( $s['name'] ); ?></span><span>（<?php echo esc_html( $s['kana'] ); ?>）</span></a></p>
<p class="btg-sv-m"><?php echo esc_html( $c['name'] . ' ' . $s['role'] ); ?><br>柔道整復師（国家資格）<br>交通事故専門アドバイザー<br>業界歴<?php echo (int) $nen; ?>年目</p>
</div>
<p class="btg-sv-bio"><?php echo wp_kses( $s['bio'], array( 'span' => array() ) ); ?><a class="btg-sv-more" href="<?php echo esc_url( $url ); ?>">プロフィールを見る →</a></p>
</div>
<div class="btg-sv-c">
<p class="btg-sv-cn">発信元：<?php echo esc_html( $c['name'] ); ?></p>
<p class="btg-sv-ci"><?php echo esc_html( $intro ); ?></p>
<dl class="btg-sv-d">
<div><dt>住所</dt><dd><span>〒<?php echo esc_html( $c['zip'] ); ?></span> <span><?php echo esc_html( $c['addr1'] ); ?></span> <span><?php echo esc_html( $c['addr2'] ); ?></span> <a href="<?php echo esc_url( $c['map'] ); ?>" target="_blank" rel="noopener">地図を見る</a></dd></div>
<div><dt>電話</dt><dd><a href="tel:<?php echo esc_attr( str_replace( '-', '', $c['tel'] ) ); ?>"><?php echo esc_html( $c['tel'] ); ?></a></dd></div>
<div><dt>受付時間</dt><dd><span>平日 9:30〜12:30／15:00〜19:30</span> <span>土曜 9:30〜13:30</span><br><span>交通事故のご相談は20:00まで受付</span></dd></div>
<div><dt>定休日</dt><dd><span>日曜・第2、第4月曜</span> <span>（祝日は通常営業）</span></dd></div>
<div><dt>アクセス</dt><dd><span>国道41号線から県道451号線に</span><span>入ってすぐ左</span><br><span>小牧ICから車で約6分</span><br><span>院の前に駐車場あり（5台）</span></dd></div>
<div><dt>ご予約</dt><dd><?php echo wp_kses( $yoyaku, array( 'span' => array() ) ); ?></dd></div>
</dl>
<p class="btg-sv-bt"><a href="<?php echo esc_url( $c['line'] ); ?>" target="_blank" rel="noopener">LINEで予約・相談</a><a class="tel" href="tel:<?php echo esc_attr( str_replace( '-', '', $c['tel'] ) ); ?>">電話する</a></p>
<p class="btg-sv-dt"><span>公開日：<?php echo esc_html( $pub ); ?></span> <span>最終更新日：<?php echo esc_html( $mod ); ?></span></p>
<p class="btg-sv-note"><span>この記事は一般的な情報です。</span><span>症状や経過には個人差があります。</span><span>強い痛みやしびれが続くときは、</span><span>医療機関の受診もご検討ください。</span></p>
</div>
</aside>
		<?php
		$ld = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'WebPage',
			'@id'          => get_permalink(),
			'url'          => get_permalink(),
			'name'         => get_the_title(),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'lastReviewed'  => get_the_modified_date( 'Y-m-d' ),
			'inLanguage'   => 'ja',
			'reviewedBy'   => array(
				'@type'    => 'Person',
				'@id'      => 'https://sekkotsuin-komaki.com/#staff-' . $key,
				'name'     => $s['name'],
				'jobTitle' => '柔道整復師',
				'url'      => $url,
				'worksFor' => array(
					'@type' => 'MedicalBusiness',
					'@id'   => 'https://sekkotsuin-komaki.com/#clinic',
					'name'  => $c['name'],
					'url'   => 'https://sekkotsuin-komaki.com/',
				),
			),
			'publisher'    => array(
				'@type'                     => 'MedicalBusiness',
				'@id'                       => 'https://sekkotsuin-komaki.com/#clinic',
				'name'                      => $c['name'],
				'url'                       => 'https://sekkotsuin-komaki.com/',
				'telephone'                 => $c['tel_n'],
				'address'                   => array(
					'@type'           => 'PostalAddress',
					'postalCode'      => $c['zip'],
					'addressRegion'   => '愛知県',
					'addressLocality' => '小牧市',
					'streetAddress'   => '小木1丁目112 プローグ小木Ⅱ 1階',
					'addressCountry'  => 'JP',
				),
				'areaServed'                => '愛知県小牧市',
				'hasMap'                    => $c['map'],
				'openingHoursSpecification' => array(
					array(
						'@type'     => 'OpeningHoursSpecification',
						'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
						'opens'     => '09:30',
						'closes'    => '12:30',
					),
					array(
						'@type'     => 'OpeningHoursSpecification',
						'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
						'opens'     => '15:00',
						'closes'    => '19:30',
					),
					array(
						'@type'     => 'OpeningHoursSpecification',
						'dayOfWeek' => 'Saturday',
						'opens'     => '09:30',
						'closes'    => '13:30',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>';
		return ob_get_clean();
	}

	function btg_supervisor_box( $content ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || post_password_required() ) {
			return $content;
		}
		// 記事内に②の枠を貼ってある場合は、自動の枠を足さない
		if ( false !== strpos( $content, 'class="btg-sv"' ) ) {
			return $content;
		}
		// 自動の枠は、①の行（または タグ「監修：村瀬」）に合わせる
		$key = has_tag( 'kanshu-murase' ) ? 'murase' : 'iwai';
		if ( false !== strpos( $content, 'class="btg-sv-line" data-sv="murase"' ) ) {
			$key = 'murase';
		} elseif ( false !== strpos( $content, 'class="btg-sv-line" data-sv="iwai"' ) ) {
			$key = 'iwai';
		}
		return $content . btg_supervisor_html( $key );
	}
	add_filter( 'the_content', 'btg_supervisor_box', 20 );

	// 段落に貼った場合は、外側の<p>を外してから表示にする
	add_filter( 'the_content', function ( $content ) {
		$out = preg_replace( '#<p[^>]*>\s*(\[監修(?:ライン)?(?:岩井|村瀬)\])\s*</p>#u', '$1', $content );
		return null === $out ? $content : $out;
	}, 10 );

	add_shortcode( '監修岩井', function () {
		return btg_supervisor_html( 'iwai' );
	} );
	add_shortcode( '監修村瀬', function () {
		return btg_supervisor_html( 'murase' );
	} );
	add_shortcode( '監修ライン岩井', function () {
		return btg_supervisor_line( 'iwai' );
	} );
	add_shortcode( '監修ライン村瀬', function () {
		return btg_supervisor_line( 'murase' );
	} );
}
