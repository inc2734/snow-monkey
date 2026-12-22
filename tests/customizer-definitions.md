# フレームワークの定義から設定を取得する検証（#1512）

WordPress 7.2、PHP 8.5.12、SQLite Database Integration 3.1.0、wp-customizer-framework 11.1.1 を使った独立サイトでの検証記録です。製品の API には未反映です。

## 比較結果

管理画面側は `customize.php` の初期化後に `Framework\Model\Customizer::get_settings()` が返す候補を基準としました。画面で同時に見える件数とは異なります。REST 側では `proc_open` を無効化し、`WP_Customize_Manager` の生成、プレビューの開始、`customize_register` の実行、定義ファイルの再読み込みはいずれも行っていません。

現行の通常リクエストでは定義が122件あり、管理画面側の候補144件と重なる ID は109件でした。122件すべてでセクションが未接続でした。重複分のうち6件はレイアウトの選択肢が空でした。

以下は検証用の親テーマで `init` 中に定義の読み込みを許可した結果です。各行は独立したケースです。

| 条件 | 管理画面側 | REST 側 | 差分 |
|---|---:|---:|---|
| 標準 | 144 | 144 | なし |
| 公開投稿タイプ book とタクソノミー genre を追加 | 170 | 170 | なし |
| 子テーマで infobar の align.php を空にする | 143 | 143 | なし |
| 上記に加え、変更前の accent-color.php と infobar の url.php を子テーマにコピー | 143 | 141 | REST では前者は所属不明、後者は未登録 |
| フックで infobar の url.php を抑止し、独自項目を1件追加して既存項目の選択肢と初期値を変更 | 144 | 144 | なし。権限不足・テーマサポート不足の各1件も除外 |
| フックで infobar/section.php を抑止 | 137 | 137 | なし |
| フックで design/panel.php を抑止 | 55 | 55 | なし |
| customize_register で WordPress の remove_control() だけを実行 | 143 | 144 | REST には accent-color が残る（保証対象外） |

共通の ID について、セクション ID、パネル ID、保存先の種別、ラベル、選択肢、初期値、現在値を比較しました。標準構成では定義165件から説明用の6件と未導入プラグイン用の15件を除外しました。機密項目はマスク後に比較しました。未認証時は REST が 401 を返しました。

## 再現手順

1. 独立した WordPress にこのブランチのテーマをコピーして有効化します。子テーマの試験用に、親テーマ変更前の `app/customizer/design/sections/base-design/controls/accent-color.php` と `app/customizer/infobar/controls/url.php` を別途保存します。標準ケースでは他の機能プラグインを有効化しません。
2. 管理者で `accent-color` の theme_mod に `#123456`、`set-browser-cache` の option に `1` を設定します。機密値にはダミーのみを使います。管理画面側は [管理リクエストでの比較手順](customizer.md#呼び出し条件) に従います。
3. REST 側は検証用の GET ルート `/test/v1/definitions` を `rest_api_init` で登録し、`permission_callback` で `current_user_can( 'customize' )` を要求します。検証では CLI でリクエスト変数を設定し、`plugins_loaded` で検証ユーザーを指定した後、`wp-load.php` の読み込みと `wp()` を通しました。HTTP 認証の試験は含みません。
4. 下記の方法で通常時の定義を記録します。次に**検証用コピーのみ**で `app/customizer/` 配下の `is_customize_preview()` を `( is_customize_preview() || ( defined( 'SM_TEST_DEFINITIONS' ) && SM_TEST_DEFINITIONS ) )` に置き換えます。対象は220ファイルの234箇所で、選択肢の条件も含みます。依存ライブラリの変更は不要です。
5. 検証用プラグインで次のフックを追加し、`?rest_route=/test/v1/definitions` で比較します。通常時は最初のフックを外します。各ケースは別リクエストで実行します。

```php
use Inc2734\WP_Customizer_Framework\App\Manager\Control_Manager;

add_action( 'init', static function () {
    define(
        'SM_TEST_DEFINITIONS',
        ( $_GET['rest_route'] ?? '' ) === '/test/v1/definitions'
            && current_user_can( 'customize' )
    );
}, 9999 );

add_action( 'snow_monkey_pre_load_customizer', static function () {
    $before = Control_Manager::get_controls();
    add_action( 'snow_monkey_post_load_customizer', static function () use ( $before ) {
        $GLOBALS['sm_test_controls'] = array_filter(
            Control_Manager::get_controls(),
            static function ( $control ) use ( $before ) {
                return ( $before[ $control->get_id() ] ?? null ) !== $control;
            }
        );
    }, PHP_INT_MAX );
}, PHP_INT_MIN );
```

ルートでは `$GLOBALS['sm_test_controls']` の各定義の `get_setting_args()`、`get_args()`、`section()`、セクションの `panel()` を参照します。オブジェクトや生の設定値を応答に含めず、ID と差分だけを記録します。

- 説明用の Content、セクション未接続、引数が空のセクション・パネルを除外します。WordPress が登録する `title_tagline` と `static_front_page` は検証用に例外としました。
- `capability` と `theme_supports` を確認し、セクションの `active_callback` ではテーマの `Customizer::is_listing_section()` が対象を認識する状態で評価します。検証ではクラスにバインドした一時クロージャで `$listing_section` を設定し、評価後に復元しました。製品化時には公開された判定手段が必要です。
- 保存先が theme_mod なら `get_theme_mod()`、option なら `get_option()` に定義の初期値を渡します。トークン等は読み取り前に除外します。選択肢や値は比較用にシリアライズし、一時環境内で照合しました。
- 読み込み抑止は `snow_monkey_pre_template_part_render` で `ltrim( $slug, '/' )` が対象パス（拡張子なし）と一致するときに空文字列を返します。追加・変更は `snow_monkey_post_load_customizer` で行います。

## 実装前に解決する点

`init` 優先度10000の時点ではこの経路の `REST_REQUEST` は未定義でした。上記のルート判定は実験専用です。パーマリンク形式や MCP 経由の要求を識別する方法は未検証です。ルート名を権限判定に使うことはできません。

別案として、プレビュー条件以降をクロージャにまとめ、権限確認後の REST コールバックで実行しました。標準と投稿タイプ追加時の ID は一致しましたが、既存の `snow_monkey_post_load_customizer` が先に走るため、独自追加項目は未定義のセクションに紐付き、`infobar-url` への変更も反映されませんでした。既存フックの再実行はしていません。

子テーマでプレビュー条件が残る場合、親テーマからの補完は意図的な無効化と区別できません。所属を確認できない設定は候補から除外しました。更新、保存時の権限・サニタイズ、変更セット、任意の独自コールバックとの互換性は今回の比較対象外です。

## 公開ページの負荷比較

同じバージョンの独立サイトで、PHP 組み込みサーバー、OPcache 有効、永続オブジェクトキャッシュなしで測定しました。未ログインのトップページを HTTP 経由で開き、各条件を4回ウォームアップ後、順番を各周でシャッフルして30回ずつ計測した中央値です。時間、メモリの純増、SQL 回数は定義ファイルの読み込み区間に限ります。ページ全体の表示時間やピークメモリではありません。

| 構成 | 読み込み条件 | 定義数 | 時間 (ms) | メモリ (KiB) | SQL |
|---|---|---:|---:|---:|---:|
| 標準 | 現行 | 122 | 6.85 | 1447 | 2 |
| 標準 | 条件なし | 165 | 8.43 | 1600 | 8 |
| 標準 | ターム・著者関連のみ条件を維持 | 162 | 7.10 | 1570 | 2 |
| 標準 | プレビューまたは customize 権限あり | 122 | 6.81 | 1437 | 2 |
| 拡張 | 現行 | 202 | 7.72 | 1764 | 2 |
| 拡張 | 条件なし | 892 | 17.18 | 4322 | 11 |
| 拡張 | ターム・著者関連のみ条件を維持 | 292 | 8.69 | 2100 | 2 |
| 拡張 | プレビューまたは customize 権限あり | 202 | 7.90 | 1754 | 2 |

再測定する場合は次の手順を使います。

1. 検証専用のテーマで `app/customizer` を3組複製し、`functions.php` の `Helper::load_files()` に渡すディレクトリだけを切り替えます。各ディレクトリのパス長やキャッシュキーが異なるため、わずかな時間差やメモリ差には誤差を含みます。
2. 条件なしでは全234箇所の `is_customize_preview()` を `true` に置換します。部分的に維持する場合は `design/sections/` の `author`、`category`、`post-tag`、`custom-taxonomy`、`woocommerce-product-category`、`woocommerce-product-tag` 配下の14ファイルを置換対象から外します。権限を用いる場合は読み込み直前に一度だけ `current_user_can( 'customize' )` を評価し、プレビュー判定と論理和を取ります。
3. `snow_monkey_pre_load_customizer` の最初と `snow_monkey_post_load_customizer` の最後で `hrtime( true )`、`memory_get_usage()`、`get_num_queries()` の差を取り、`wp()` 後に定義を数えます。HTML は描画しません。計測のために `get_args()` を呼ぶと遅延評価が走るので避けます。
4. 拡張構成では公開カスタム投稿タイプ5種（アーカイブあり）と公開タクソノミー1種を登録し、カテゴリー、タグ、追加タクソノミーを各100件にして同じ測定を行います。

条件を外しても、標準で122件、拡張で202件の `ui_args_callback` は未評価のままでした。一方、ターム・ユーザーの取得やセクションとコントロールの生成は先に行われます。権限だけで分岐する場合、管理者として公開ページを開いたときにも拡張構成の892件が登録されました。

別途 CLI で管理者を指定して、読み込み前に検証ルートの要求と権限の両方を確認した場合、公開ページでは202件、検証 REST では892件が登録されました。未認証の REST は401でした。いずれも除外処理前の定義数です。要求の判別には上記と同じ検証用のクエリーパラメーターを使いました。
