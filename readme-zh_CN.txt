=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, two-factor, login, security
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

设置 Wordfence Login Security 在通过 2FA 验证后记住设备的时长,可全局设置,也可按用户设置。

== Description ==

Wordfence Login Security 可以在 2FA 验证成功后记住设备(“记住 30 天”复选框)。Wordfence 没有提供设置时长的界面,但它以 `remember-device-duration` 设置项存储。此插件可对其进行设置,支持全局和按用户设置。

* 在 设置 → 2FA Extended Duration for Wordfence 中设置全局默认天数(默认 30,最大 3650)。
* 可在用户个人资料中为每个用户设置自定义值(仅管理员)。留空 = 默认值。
* 有自定义值的用户将获得恰好该时长,但前提是登录时勾选了复选框。
* 已设置的 Cookie 保持原有的有效期;新值从下次登录起生效。
* 停用时恢复 Wordfence 默认值(30 天);删除时会移除选项和用户的值。

这是一个独立的附加插件,与 Defiant Inc. 或 Wordfence 无关联。“Wordfence”是其各自所有者的商标。它使用 Wordfence Login Security 的内部类,这些类可能随更新而变化。使用风险自负。

== Installation ==

1. 将插件文件夹上传到 `wp-content/plugins/`(或在 插件 → 安装插件 中上传 ZIP)并启用。
2. 在 Wordfence 的 Login Security → 设置 中,开启“允许记住设备”。
3. 在 设置 → 2FA Extended Duration for Wordfence 中设置默认天数。
4. 可选:在用户个人资料中填写“2FA 有效期(天)”字段。

== Changelog ==

= 1.2.1 =
* 新增翻译:西班牙语、葡萄牙语(巴西)、荷兰语、波兰语、日语和简体中文。

= 1.2.0 =
* 通过 GitHub 发布版本实现自动更新(Plugin Update Checker 6.x),并提供本地化的“查看详情”弹窗;英语现为源语言(德语、丹麦语、意大利语和法语为翻译);显示名称改为“2FA Extended Duration for Wordfence”;新增 readme 文件和英文 README。

= 1.1.5 =
* 文件夹、主文件、文本域和仓库已重命名为 2fa-extended-duration-for-wordfence。

= 1.1.0 =
* 按用户设置的自定义值(用户个人资料),默认 30 天,以及有自定义值的用户概览。

= 1.0.0 =
* 第一个版本(全局时长)。
