# ROBO

[![Vydání](https://img.shields.io/github/v/release/pihrt-com/robo?display_name=tag&sort=semver&label=verze&logo=github)](https://github.com/pihrt-com/robo/releases) [![Stažení](https://img.shields.io/github/downloads/pihrt-com/robo/total?label=stažení&logo=github)](https://github.com/pihrt-com/robo/releases) [![Poslední změna](https://img.shields.io/github/last-commit/pihrt-com/robo/main?label=aktualizováno&logo=git)](https://github.com/pihrt-com/robo/commits/main)

ROBO je samostatná webová aplikace pro řízení robotické soutěže od přípravy ročníku přes technickou kontrolu a kvalifikační jízdy až po zveřejnění výsledků. Přepnutí jazyka ročníku lokalizuje přihlašovací, pracovní i veřejné obrazovky pro uživatele; správa systému zůstává v administrativním jazyce. Pracovní záhlaví zobrazuje datum a čas vlevo, souhrn soutěže uprostřed a přihlášeného uživatele s odhlášením a nápovědou vpravo; souhrn obsahuje počet týmů, zbývající a dokončené záznamy, stav spojení a stav ukládání.

## Co aplikace dělá

- Přihlašuje uživatele podle rolí a zpřístupňuje jim jen jejich pracovní obrazovky.
- Zapisuje technickou přejímku vozítek, kvalifikační jízdy na dvou drahách, průjezdní body, časy a penalizace.
- Průběžně počítá a veřejně zobrazuje pořadí týmů.
- Spravuje soutěžní ročníky, týmy, školy, soutěžící, uživatele, role, texty rozhraní a auditní záznamy.
- Exportuje výsledky do XLSX a připravuje data pro aplikaci Playoff.

## Role a pracovní obrazovky

- Správce má přístup k technické kontrole, oběma drahám, celkovému pořadí a správě systému.
- Technická přejímka pracuje jen s kontrolou rozměrů a konstrukčních podmínek vozítek, poznámkami, výsledkem a technickou penalizací.
- Obsluha dráhy 1 a dráhy 2 zapisuje průjezdní body, pět časů kompletních kol, nezastavení a potvrzení výsledku pouze pro týmy své dráhy.
- Divák má přístup k průběžnému pořadí bez možnosti měnit data.
- Záhlaví zobrazuje přihlášené jméno, roli a jen ty položky navigace, které odpovídají oprávnění účtu.

Pracovní souhrn v záhlaví technické kontroly počítá všechny týmy. Na každé dráze naopak počítá pouze týmy přiřazené dané dráze, takže například při osmi týmech ukazuje technikovi `Hotovo: 4` z celkových čtyř řádků. Na systémových stránkách a v pořadí se pracovní čítače nezobrazují. Na telefonu na šířku se značka a název stránky skládají do jednoho kompaktního řádku a navigace používá menší ovládací prvky.

## Průběh soutěže

Technická kontrola používá tři tří stavová pole: nevyplněno, splněno a nesplněno. Jakmile je některá podmínka nesplněna, aplikace použije nastavenou technickou penalizaci. Poznámku lze uložit samostatně a její přítomnost je viditelná v řádku týmu.

Týmy s lichým číslem patří na dráhu 1 a týmy se sudým číslem na dráhu 2. Krátké kliknutí zvýší počet průjezdů, podržení otevře přesnou opravu hodnoty a běžné kliknutí na čas otevře zadání kompletního kola. Po potvrzení jízdy aplikace vybere nejlepší platný čas a připočte penalizaci za nezastavení i technickou kontrolu.

Celkové pořadí řadí týmy s platným časem podle výsledného času včetně penalizací. Týmy bez platného času porovnává podle nejvzdálenějšího dosaženého bodu a počtu jeho průjezdů. Tabulka se průběžně obnovuje bez nutnosti načíst celou stránku znovu.

## Veřejná obrazovka

Veřejné průběžné výsledky jsou dostupné bez přihlášení na adrese `/robo/public` i z přihlašovací stránky. Adresa funguje se závěrečným lomítkem i bez něj. Obrazovka zobrazuje pořadí, číslo týmu, školu, soutěžící a výsledný čas. Data i nastavení zobrazení se obnovují každých 10 sekund.

Ve správě systému v kartě „Veřejné pořadí“ lze zvolit celý seznam nebo automatické střídání stránek pro projektor a informační monitor. Výchozí interval je 4 sekundy a lze jej nastavit v rozsahu 1 až 300 sekund. Počet řádků na stránku se přizpůsobuje výšce obrazovky. V záhlaví je číslo stránky a při více stránkách odpočet. Popisky lze změnit v části **Texty stránek (CZ/EN) → Veřejné pořadí** pomocí klíčů `page_number` a `page_countdown`. Při úpravě zachovejte zástupné hodnoty `{current}`, `{total}` a `{seconds}`.

## Správa soutěže

Správce nastavuje aktivní ročník, datum soutěže, jazyk a počet týmů. Samostatně upravuje texty českého a anglického rozhraní, hodnoty penalizací, uživatelské účty a role, školy, soutěžící a systémový log. Historický neaktivní ročník lze po potvrzení odstranit včetně soutěžních dat; aktivní ročník aplikace chrání před smazáním. Správcovský rozcestník používá tlačítka pro jednotlivé oblasti bez opakování slova „Nastavení“.

Číslo existujícího týmu nelze ručně změnit. Nový tým dostane na serveru další volné číslo. Import XLSX zobrazí před nahrazením dat náhled, rozpozná běžné české i anglické názvy sloupců a přijme také soubor, ve kterém číslo týmu nebo soutěžící chybí. Chybějící čísla doplní podle pořadí neprázdných řádků, chybějící soutěžící ponechá prázdné a nesouvisející sloupce ignoruje.

## Exporty a Playoff

Celkové pořadí lze exportovat do XLSX pro další zpracování. Export pro Playoff vytváří list `Pojmenování týmů` se sloupci `ID týmu`, `Škola / adresa školy`, `Jméno soutěžícího` a `Nejlepší čas jízdy`; oba soutěžící jsou uloženi v jednom textovém poli a čas používá formát `MM:SS:MMM`.

Správce může na stránce **Systém → API pro Playoff** vytvořit dlouhý náhodný klíč nebo aktivní klíč znovu zobrazit. Klíč se v databázi ověřuje SHA-256 otiskem a pro zobrazení správci je uložen šifrovaně pomocí místního tajemství instalace. Endpoint `/robo/api/v1` vrací JSON aktivního ročníku s poli `team_number`, `rank`, `best_time_ms`, `best_time`, `school` a `contestants`; přidaný příznak `best_time_includes_penalties` určuje, zda zvolený nejlepší čas zahrnuje penalizace. Správce může volit nejlepší čas včetně penalizací nebo pouze čas jízdy, zatímco pořadí týmů vždy vychází z výsledného času včetně penalizací. Klíč lze předat v dotazu `/robo/api/v1?key=VÁŠ_KLÍČ` nebo doporučenou hlavičkou `Authorization: Bearer VÁŠ_KLÍČ`. Nový klíč okamžitě zneplatní předchozí.

## Instalace

1. Nahrajte obsah repozitáře do webového adresáře `/robo/`.
2. V prohlížeči otevřete `/robo/install.php`.
3. Zadejte připojení k MySQL nebo MariaDB a vytvořte první účet správce.
4. Po dokončení instalace vznikne místní konfigurace `config/local.php`; její přítomnost zablokuje opakované spuštění instalátoru.

Server musí poskytovat PHP 8.2 nebo novější, PDO s ovladačem MySQL, rozšíření ZIP a databázi MySQL nebo MariaDB. Pro šifrované úplné zálohy musí ZIP podporovat AES-256.

## Aktualizace a zálohy

Správce může ověřit nejnovější veřejné vydání na GitHubu a nainstalovat pouze ověřený soubor `robo-update.zip`. Aktualizátor kontroluje novější verzi, HTTPS adresu, SHA-256, bezpečné cesty v archivu a zachovává `config/local.php`. Při neúspěchu obnoví původní změněné soubory.

Úplná záloha obsahuje databázi, účty, nastavení, místní konfiguraci a spravované soubory aplikace. Archiv je chráněn heslem a šifrováním AES-256. Obnova před nahrazením současných dat ověřuje heslo, strukturu archivu, velikosti a kontrolní součty. Každou uloženou zálohu může správce samostatně odstranit po potvrzení; smazání se zaznamená do systémového logu.

## Bezpečnost a audit

Každý zápis vyžaduje platnou relaci, oprávnění role a CSRF token. Hesla jsou ukládána přes `password_hash`, cookies relace jsou HTTP-only a SameSite Strict a při HTTPS používají příznak Secure. Relace skončí po osmi hodinách nečinnosti a její identifikátor se pravidelně obnovuje. Přihlášení omezuje opakované neúspěšné pokusy z jedné IP adresy.

Správa systému obsahuje obrazovku Bezpečnost a audit s počty neúspěšných a blokovaných přihlášení, odmítnutých CSRF požadavků a ukončených relací za posledních 24 hodin, seznamem aktivních blokací a posledními bezpečnostními událostmi. Úplný auditní log zachovává uživatele, ročník, čas, IP adresu, druh události a podrobnosti každé soutěžní či správcovské změny. Správce může odstranit jednotlivý záznam nebo celý log po opsání potvrzovacího textu; hromadné vymazání odstraní všechny záznamy i jejich ID a další záznam začne ID 1.

## Vývoj

Dne 30. 11. 2026 bylo v pracovním stromu `C:\GitHub\robo` doplněno automatické stránkování veřejného pořadí s nastavitelným intervalem a překlady záhlaví.

## Historie verzí

Podrobný přehled vydání a oprav je v souboru [CHANGELOG.md](CHANGELOG.md).
