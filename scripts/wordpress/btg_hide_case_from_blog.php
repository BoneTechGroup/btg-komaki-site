
/* BTG: ブログ一覧（/blog/）に「症例紹介」の記事を出さない
 * 症例の記事は、トップの「実際の症例紹介」と症例一覧（/blog/category/case/）には今まで通り出る。
 * 元に戻すときは、このかたまりを消す。公式の子テーマ swell_child の functions.php に貼る。
 * 12 は カテゴリー「症例紹介」（slug: case）のID。
 */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_home() ) {
		$not   = (array) $q->get( 'category__not_in' );
		$not[] = 12;
		$q->set( 'category__not_in', $not );
	}
}, 99 ); // テーマの処理より後に実行する
