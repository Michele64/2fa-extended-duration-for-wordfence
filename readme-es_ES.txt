=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, two-factor, login, security
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Define cuánto tiempo recuerda Wordfence Login Security un dispositivo tras la comprobación 2FA, de forma global y por usuario.

== Description ==

Wordfence Login Security puede recordar un dispositivo tras una comprobación 2FA correcta (la casilla «Recordar durante 30 días»). Wordfence no ofrece ninguna interfaz para la duración, pero se guarda como el ajuste `remember-device-duration`. Este plugin lo define, de forma global y por usuario.

* Valor global predeterminado en días (por defecto 30, máximo 3650) en Ajustes → 2FA Extended Duration for Wordfence.
* Valor propio opcional por usuario en el perfil de usuario (solo administradores). Vacío = valor predeterminado.
* Un usuario con valor propio obtiene exactamente esa duración, pero solo si la casilla está marcada al iniciar sesión.
* Las cookies ya creadas conservan su vida útil anterior; el nuevo valor se aplica desde el siguiente inicio de sesión.
* Al desactivar se restaura el valor predeterminado de Wordfence (30 días); al eliminar se borran las opciones y los valores de los usuarios.

Es un complemento independiente y no está afiliado a Defiant Inc. ni a Wordfence. «Wordfence» es una marca de sus respectivos propietarios. Usa clases internas de Wordfence Login Security que pueden cambiar con las actualizaciones. Úsalo bajo tu propia responsabilidad.

== Installation ==

1. Sube la carpeta del plugin a `wp-content/plugins/` (o sube el ZIP en Plugins → Añadir nuevo) y actívalo.
2. En Wordfence, en Login Security → Ajustes, activa «Permitir recordar el dispositivo».
3. En Ajustes → 2FA Extended Duration for Wordfence define el valor predeterminado en días.
4. Opcional: rellena el campo «Duración de 2FA (días)» en el perfil de un usuario.

== Changelog ==

= 1.2.1 =
* Añadidas traducciones al español, portugués (Brasil), neerlandés, polaco, japonés y chino (simplificado).

= 1.2.0 =
* Actualizaciones automáticas mediante versiones de GitHub (Plugin Update Checker 6.x) con ventana «Ver detalles» localizada; el inglés es ahora el idioma de origen (alemán, danés, italiano y francés como traducciones); el nombre mostrado cambia a «2FA Extended Duration for Wordfence»; se añaden archivos readme y un README en inglés.

= 1.1.5 =
* Carpeta, archivo principal, dominio de texto y repositorio renombrados a 2fa-extended-duration-for-wordfence.

= 1.1.0 =
* Valor propio por usuario (perfil de usuario), predeterminado 30 días, resumen de los usuarios con valor propio.

= 1.0.0 =
* Primera versión (duración global).
