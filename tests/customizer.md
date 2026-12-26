# カスタマイザー設定の取得・検証・更新

`Framework\Model\Customizer` は現在のユーザーが操作できる Snow Monkey の設定を取得・検証・更新する PHP 層です。認証処理や公開エンドポイントは含みません。

## 前提

このブランチの検証には wp-customizer-framework の `feature/12-deferred-customizer-ui`（`d1c4365`）を使いました。`composer.lock` の 11.1.1 には `setting()` と `register_ui()` がありません。検証環境を再作成するときは Composer のインストール後、当該コミットの `src/` を `vendor/inc2734/wp-customizer-framework/src/` に反映してください。リリース前に依存バージョンとロックファイルの更新が必要です。

## 呼び出し条件

通常の PHP では、WordPress の `wp_loaded` 完了後に呼び出します。REST ではルートの権限確認後に呼び出せます。認証とルートの登録は呼び出し側の責務です。

```php
$settings = \Framework\Model\Customizer::get_settings();
$accent   = \Framework\Model\Customizer::get_setting( 'accent-color' );
```

通常ページでは `Framework::setting()` で既定値などを登録し、UI の組み立てを保留します。権限を確認した後、初回の取得時に `Framework::load_ui()` が登録処理を一度だけ実行します。WordPress のプレビューは開始せず、`customize_register` も実行しません。単一取得でも同じ UI 定義を読み込みます。

カスタマイザーのプレビューでは `Framework::register_ui()` を呼んだ時点で UI を組み立てます。カスタマイザー管理画面での取得は、従来どおり `load-customize.php` 完了後に WordPress の登録内容を使います。初回取得時に未実行なら `customize_controls_init` と `customize_controls_enqueue_scripts` までを実行します。

## 子テーマや My Snow Monkey からの変更

ファイルの差し替え、空ファイル、`snow_monkey_pre_template_part_render` での読み込み抑止は従来の経路を通ります。古いコピー内の `is_customize_preview()` で登録を中断すると、通常リクエストでは取得できません。UI の登録部分を `Framework::register_ui()` に移してください。

通常リクエストの `snow_monkey_post_load_customizer` では UI が未登録の場合があります。フロントでも必要な既定値には `get_setting()` を使い、コントロールの変更には UI 登録後のフックを使います。

```php
use Inc2734\WP_Customizer_Framework\Framework;

add_action( 'snow_monkey_post_load_customizer', static function () {
    $setting = Framework::get_setting( 'accent-color' );
    if ( $setting ) {
        $setting->set_arg( 'default', '#123456' );
    }
} );

add_action( 'snow_monkey_post_load_customizer_ui', static function () {
    $control = Framework::get_control( 'infobar-link-target' );
    if ( $control ) {
        $control->set_args( array( 'label' => 'リンクの開き方' ) );
    }
} );
```

WordPress の `customize_register` や管理画面専用フックだけで行った削除・差し替えは、通常の PHP には反映されません。両方で無効化する場合はテンプレートの読み込みを抑止するか、上記の UI フックで `$control->set_arg( 'active_callback', '__return_false' )` を指定してください。

## 取得結果

- 一覧は設定 ID をキーとする配列です。単一取得も同じ判定を通ります。必ず `is_wp_error()` を先に確認してください。
- Snow Monkey の定義読み込みとその前後の専用フックで追加・置換された Framework の定義を対象とします。最終的な同一 ID の設定とコントロールが一対一で対応し、所属セクション・パネルと権限が有効であることを確認します。説明用、別の Framework 利用者の定義、WordPress に直接追加した設定、複数設定を束ねるコントロールは対象外です。
- ページ種別に応じた絞り込みはテーマが明示した箇所だけ省きます。プラグイン要件、差し替えたコールバック、セクションやパネルの無効化は尊重します。旧版のセクションをコピーした独自の表示条件はそのまま評価されます。
- `active` は現在のコントロールの状態です。テーマが一時的な表示条件として `Framework\Model\Customizer\Control_Visibility` で包んだコールバックは、偽でも候補に含めます。通常のコールバックが偽を返すと候補から除きます。通常の PHP で渡す引数は Framework のオブジェクトです。WordPress のクラスを型指定したコールバックで型エラーになる項目は除きます。取得結果から更新可否は判断できません。
- `sensitive` が真なら `value` と `default` は null、`choices` と `input_attrs` は空配列です。独自項目は `snow_monkey_customizer_sensitive_setting` フィルターで第2引数の ID を調べて追加指定できます。ラベルや説明などに秘密値を埋め込まないでください。

| エラーコード | 条件 |
|---|---|
| `unauthorized` | 現在のユーザーに customize 権限がない |
| `customizer_not_ready` | 初期化や UI 登録が未完了、別サイトに切り替え中、または未対応のプレビュー |
| `customizer_preview_values` | 変更セットまたは未保存のプレビュー値がある |
| `unrecognized` | 単一取得で対象に含まれない ID を指定した |

## 検証と再現手順

独立した WordPress テスト環境で `vendor/bin/phpunit -c .phpunit.xml.dist --filter Customizer_Test` を実行します。各ケースを別プロセスで実行して、プレビューのフィルターや UI 登録状態を分離します。今回の環境は WordPress 7.2、PHP 8.5、SQLite です。

1. 変更前と変更後で同じデータを使い、カスタマイザー管理画面の `load-customize.php` 完了後と、通常の管理者リクエストの `wp_loaded` 完了後に一覧を取得します。ID をキーに各フィールドを比較します。標準構成は144件、公開投稿タイプ5件とカテゴリー・タグ・独自タクソノミーを各100タームにした構成は871件で、対象 ID はすべて一致しました。
2. 管理画面同士では全項目が一致しました。通常の PHP との差は `h2-style`、`h3-style`、`widget-title-style` の `active` のみでした。テーマ CSS の読み込み条件を満たさない場合も候補に残ります。
3. 隔離環境で `rest_api_init` に検証用の GET ルートを2つ登録し、どちらも `current_user_can( 'customize' )` を要求します。片方だけで一覧を取得します。アプリケーションパスワードで認証し、コールバックの前後で `Control_Manager::get_controls()` の件数を調べます。未認証は401、認証済みの別ルートでは0件のまま、取得時は0件から165件になりました。説明用・要件を満たさない項目などを除いた取得結果は144件です。
4. 子テーマの `app/customizer/infobar/controls/url.php` を空にする場合と、同じ ID を登録して `active_callback` で偽を返す場合を試します。どちらも取得結果は143件です。親テーマに戻すと144件に戻ります。

## 通常の PHP からの検証・更新

`wp_loaded` 完了後の通常リクエストで、設定 ID をキーとする配列を渡します。どちらのメソッドも成功時は `true`、失敗時は `WP_Error` を返します。個別の入力エラーでは `get_error_data()` で対象 ID を取得できます。

```php
use Framework\Model\Customizer;

$values = array(
    'infobar-link-target' => '_target',
    'infobar-url'         => 'https://example.org/',
);
$validation = Customizer::validate_settings( $values );
```

`validate_settings()` は設定値を保存しません。`update_settings( $values )` は単独でも検証を行い、成功すると新しい変更セットを直ちに公開します。下書きの編集や予約公開には対応していません。既存のカスタマイザーや POST されたプレビュー値がある場合は処理を拒否します。

初期値に戻す場合も、取得した初期値を通常の更新として保存します。保存値が残るため、テーマの初期値が後日変更されても自動では追従しません。

```php
$setting = Customizer::get_setting( 'accent-color' );
if ( ! is_wp_error( $setting ) && ! $setting['sensitive'] && null !== $setting['default'] ) {
    $result = Customizer::update_settings( array( 'accent-color' => $setting['default'] ) );
}
```

- 対象は読み取り候補に含まれ、WordPress の登録後も設定・コントロール・親要素の権限と有効性を満たす項目です。機密項目、配列形式の設定 ID、`null` は受け付けません。
- 変更予定値を全部反映した状態で表示条件を確認します。非表示のままの項目は `inactive_setting` になります。テーマ CSS の読み込みを条件とする項目もこの制限を受けます。
- 変更時は `customize_register` が実行されます。呼び出しごとに一時的なマネージャーを作成し、終了時に登録・プレビュー用フックを解除します。独自フックによる外部処理の取り消しや、公開後のファイル書き込みの成否までは保証しません。

## 変更セットの検証範囲

通常の読み取り後、コアの `_wp_customize_publish_changeset()` と同じ順序でコア設定と `customize_register` を実行し、変更予定値を `set_post_value()` で全件登録します。必要な設定を `preview()` した状態で依存条件とサニタイズを評価します。

- 投稿タイプ別のレイアウトと抜粋表示を逆順に指定しても、同じ値を保存できました。
- `save_changeset_post()` の下書きでは保存済みの値は変わりません。公開時は theme_mod と option が更新され、`customize_save`、各設定の保存フック、`customize_save_after` が実行されました。
- 未登録 ID、権限不足、独自の検証エラー、不正な色を含む公開は `transaction_fail` になり、有効な項目も保存されませんでした。
- `infobar-link-target` には `validate_callback` を追加しました。表示状態にかかわらず、WordPress に登録されたコントロールの `choices` にある文字列だけを受け付けます。子テーマで変更した選択肢が反映され、選択肢外の値やコントロールが削除された場合は `invalid_choice` になります。変更予定の URL を踏まえた表示判定は別に行います。
- 隔離したテスト用 WordPress に書き込み可能な `.htaccess` を用意し、`set-browser-cache` を検証するだけではファイルが変化しないことを確認しました。`update_settings()` で有効化すると `ExpiresActive On` が追加され、取得した初期値 `false` で再度更新するとルールが削除されました。`customize_save_set-browser-cache` は計2回実行されました。
