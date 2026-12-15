=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, two-factor, login, security
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Define por quanto tempo o Wordfence Login Security lembra um dispositivo após a verificação 2FA – globalmente e por usuário.

== Description ==

O Wordfence Login Security pode lembrar um dispositivo após uma verificação 2FA bem-sucedida (a caixa “Lembrar por 30 dias”). O Wordfence não oferece interface para a duração, mas ela é armazenada como a configuração `remember-device-duration`. Este plugin a define – globalmente e por usuário.

* Padrão global em dias (padrão 30, máximo 3650) em Configurações → 2FA Extended Duration for Wordfence.
* Valor próprio opcional por usuário no perfil do usuário (somente administradores). Vazio = padrão.
* Um usuário com valor próprio recebe exatamente essa duração, mas somente se a caixa estiver marcada no login.
* Cookies já definidos mantêm sua duração anterior; o novo valor se aplica a partir do próximo login.
* Na desativação, o padrão do Wordfence (30 dias) é restaurado; na exclusão, as opções e os valores dos usuários são removidos.

Este é um complemento independente e não é afiliado à Defiant Inc. nem ao Wordfence. “Wordfence” é uma marca de seus respectivos proprietários. Ele usa classes internas do Wordfence Login Security que podem mudar com as atualizações. Use por sua conta e risco.

== Installation ==

1. Envie a pasta do plugin para `wp-content/plugins/` (ou envie o ZIP em Plugins → Adicionar novo) e ative-o.
2. No Wordfence, em Login Security → Configurações, ative “Permitir lembrar o dispositivo”.
3. Em Configurações → 2FA Extended Duration for Wordfence, defina o padrão em dias.
4. Opcional: preencha o campo “Duração do 2FA (dias)” no perfil de um usuário.

== Changelog ==

= 1.2.1 =
* Adicionadas traduções para espanhol, português (Brasil), holandês, polonês, japonês e chinês (simplificado).

= 1.2.0 =
* Atualizações automáticas via releases do GitHub (Plugin Update Checker 6.x) com popup “Ver detalhes” localizado; o inglês agora é o idioma de origem (alemão, dinamarquês, italiano e francês como traduções); o nome exibido mudou para “2FA Extended Duration for Wordfence”; arquivos readme e um README em inglês adicionados.

= 1.1.5 =
* Pasta, arquivo principal, text domain e repositório renomeados para 2fa-extended-duration-for-wordfence.

= 1.1.0 =
* Valor próprio por usuário (perfil do usuário), padrão de 30 dias, visão geral dos usuários com valor próprio.

= 1.0.0 =
* Primeira versão (duração global).
