=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, two-factor, login, security
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Określa, jak długo Wordfence Login Security pamięta urządzenie po weryfikacji 2FA – globalnie i dla każdego użytkownika.

== Description ==

Wordfence Login Security może zapamiętać urządzenie po pomyślnej weryfikacji 2FA (pole „Zapamiętaj na 30 dni”). Wordfence nie udostępnia interfejsu do ustawienia czasu, ale jest on zapisany jako ustawienie `remember-device-duration`. Ta wtyczka je ustawia – globalnie i dla każdego użytkownika.

* Globalna wartość domyślna w dniach (domyślnie 30, maksymalnie 3650) w Ustawienia → 2FA Extended Duration for Wordfence.
* Opcjonalna własna wartość dla użytkownika w jego profilu (tylko administratorzy). Puste = domyślnie.
* Użytkownik z własną wartością otrzymuje dokładnie taki czas, ale tylko jeśli pole jest zaznaczone przy logowaniu.
* Już ustawione ciasteczka zachowują dotychczasowy czas życia; nowa wartość obowiązuje od następnego logowania.
* Przy dezaktywacji przywracana jest wartość domyślna Wordfence (30 dni); przy usunięciu opcje i wartości użytkowników są usuwane.

To niezależny dodatek niepowiązany z Defiant Inc. ani Wordfence. „Wordfence” jest znakiem towarowym odpowiednich właścicieli. Korzysta z wewnętrznych klas Wordfence Login Security, które mogą się zmieniać wraz z aktualizacjami. Używasz na własne ryzyko.

== Installation ==

1. Prześlij folder wtyczki do `wp-content/plugins/` (lub prześlij plik ZIP w Wtyczki → Dodaj nową) i aktywuj ją.
2. W Wordfence w Login Security → Ustawienia włącz „Zezwalaj na zapamiętywanie urządzenia”.
3. W Ustawienia → 2FA Extended Duration for Wordfence ustaw wartość domyślną w dniach.
4. Opcjonalnie: wypełnij pole „Czas trwania 2FA (dni)” w profilu użytkownika.

== Changelog ==

= 1.2.1 =
* Dodano tłumaczenia: hiszpański, portugalski (Brazylia), niderlandzki, polski, japoński i chiński (uproszczony).

= 1.2.0 =
* Automatyczne aktualizacje przez wydania GitHub (Plugin Update Checker 6.x) ze zlokalizowanym oknem „Szczegóły”; angielski jest teraz językiem źródłowym (niemiecki, duński, włoski i francuski jako tłumaczenia); wyświetlaną nazwę zmieniono na „2FA Extended Duration for Wordfence”; dodano pliki readme i angielski README.

= 1.1.5 =
* Folder, plik główny, domena tekstowa i repozytorium zmieniono na 2fa-extended-duration-for-wordfence.

= 1.1.0 =
* Własna wartość dla użytkownika (profil użytkownika), domyślnie 30 dni, przegląd użytkowników z własną wartością.

= 1.0.0 =
* Pierwsza wersja (globalny czas trwania).
