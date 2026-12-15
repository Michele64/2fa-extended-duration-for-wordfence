=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, two-factor, login, security
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

2FA の確認後に Wordfence Login Security がデバイスを記憶する期間を、全体およびユーザーごとに設定します。

== Description ==

Wordfence Login Security は、2FA の確認に成功した後にデバイスを記憶できます(「30 日間記憶する」チェックボックス)。Wordfence にはこの期間を設定する画面がありませんが、期間は `remember-device-duration` という設定として保存されています。このプラグインは、それを全体およびユーザーごとに設定します。

* 設定 → 2FA Extended Duration for Wordfence で、全体の初期値を日数で設定(初期値 30、最大 3650)。
* ユーザープロフィールで、ユーザーごとの独自の値を任意で設定(管理者のみ)。空欄 = 初期値。
* 独自の値を持つユーザーには、ログイン時にチェックボックスをオンにした場合に限り、その期間がそのまま適用されます。
* すでに設定された Cookie は元の有効期間のままで、新しい値は次回のログインから適用されます。
* 無効化すると Wordfence の初期値(30 日)に戻り、削除するとオプションとユーザーの値が削除されます。

これは独立したアドオンであり、Defiant Inc. や Wordfence とは無関係です。「Wordfence」はそれぞれの所有者の商標です。Wordfence Login Security の内部クラスを使用しており、これらは更新で変わる可能性があります。自己責任でご利用ください。

== Installation ==

1. プラグインのフォルダーを `wp-content/plugins/` にアップロード(またはプラグイン → 新規追加で ZIP をアップロード)して有効化します。
2. Wordfence の Login Security → 設定 で「デバイスの記憶を許可」をオンにします。
3. 設定 → 2FA Extended Duration for Wordfence で、初期値を日数で設定します。
4. 任意: ユーザープロフィールの「2FA の有効期間(日)」欄に入力します。

== Changelog ==

= 1.2.1 =
* スペイン語、ポルトガル語(ブラジル)、オランダ語、ポーランド語、日本語、中国語(簡体字)の翻訳を追加しました。

= 1.2.0 =
* GitHub リリースによる自動更新(Plugin Update Checker 6.x)と、ローカライズされた「詳細を表示」ポップアップを追加。英語がソース言語になりました(ドイツ語、デンマーク語、イタリア語、フランス語は翻訳)。表示名を「2FA Extended Duration for Wordfence」に変更し、readme ファイルと英語の README を追加しました。

= 1.1.5 =
* フォルダー、メインファイル、テキストドメイン、リポジトリの名前を 2fa-extended-duration-for-wordfence に変更しました。

= 1.1.0 =
* ユーザーごとの独自の値(ユーザープロフィール)、初期値 30 日、独自の値を持つユーザーの一覧。

= 1.0.0 =
* 最初のバージョン(全体の有効期間)。
