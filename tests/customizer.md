# カスタマイザー設定の読み取り

`Framework\Model\Customizer` は現在のユーザーが操作できる Snow Monkey の設定候補を取得する PHP 層です。保存処理、認証処理、公開エンドポイントは含みません。

## 呼び出し条件

WordPress を読み込む前から、認証済みの独立したカスタマイザー管理リクエストとして起動します。テーマ読み込み時の `is_customize_preview()`、`is_admin()`、`$pagenow` に依存する既存のカスタマイズを反映するためです。通常のフロントエンドや REST コールバックでこれらを後から変更しても、読み飛ばした定義やフックは復元できません。

検証用の独立した PHP プロセスで、対象サイトのホストや既存の認証済みセッションなどのリクエスト環境を設定した後、グローバルスコープで次の順に実行します。`$root` は検証用 WordPress の絶対パスです。Web 公開用のスクリプトとして配置しないでください。

```php
$path = '/wp-admin/customize.php';
$_SERVER['PHP_SELF']        = $path;
$_SERVER['SCRIPT_NAME']     = $path;
$_SERVER['REQUEST_URI']     = $path;
$_SERVER['SCRIPT_FILENAME'] = $root . $path;

require $root . '/wp-admin/admin.php';

$settings = \Framework\Model\Customizer::get_settings();
$accent   = \Framework\Model\Customizer::get_setting( 'accent-color' );
```

WordPress の管理画面の認証・初期化を通し、HTML の出力前に取得します。最初の取得時に `customize_controls_init` と `customize_controls_enqueue_scripts` までを実行します。実画面で比較する場合は `customize_controls_print_footer_scripts` の優先度 999 で同じ API を呼びます。描画中のフックや JavaScript でのみ変更される項目は別途確認が必要です。

## 取得結果

- 一覧は設定 ID をキーとする配列です。単一取得も同じ判定を通ります。必ず `is_wp_error()` を先に確認してください。
- Snow Monkey の定義読み込みとその前後の専用フックで追加・置換された Framework の定義を対象とします。最終的な同一 ID の設定とコントロールが一対一で対応し、所属セクション・パネルと権限が有効であることを確認します。説明用、別の Framework 利用者の定義、WordPress に直接追加した設定、複数設定を束ねるコントロールは対象外です。
- ページ種別に応じた絞り込みはテーマが明示した箇所だけ省きます。プラグイン要件、差し替えたコールバック、セクションやパネルの無効化は尊重します。旧版のセクションをコピーした独自の表示条件はそのまま評価されます。
- `active` は現在のコントロールの状態です。依存条件が未成立の項目も候補として返すことがあります。取得結果から更新可否は判断できません。
- `sensitive` が真なら `value` と `default` は null、`choices` と `input_attrs` は空配列です。独自項目は `snow_monkey_customizer_sensitive_setting` フィルターで第2引数の ID を調べて追加指定できます。ラベルや説明などに秘密値を埋め込まないでください。

| エラーコード | 条件 |
|---|---|
| `unauthorized` | 現在のユーザーに customize 権限がない |
| `customizer_not_ready` | 必要な管理画面の初期化が未完了、または別テーマのプレビュー |
| `customizer_preview_values` | 変更セットまたは未保存のプレビュー値がある |
| `unrecognized` | 単一取得で対象に含まれない ID を指定した |

## 回帰テスト

独立した WordPress テスト環境で `vendor/bin/phpunit -c .phpunit.xml.dist --filter Customizer_Test` を実行します。テストは通常の WordPress テストブートストラップ後に、プロセスを分けてプレビュー時の定義を読み込んでいます。実リクエストの初期化順は上記の独立プロセスと実画面の両方で比較してください。
