# Portfolio – Angelina Frühwirth

## 1. Kurzbeschreibung

Im Rahmen von IM V habe ich mein eigenes Portfolio konzipiert, gestaltet und technisch umgesetzt. Mein Ziel war es, eine persönliche Website zu erstellen, auf der ich sowohl Projekte aus dem Studium als auch berufliche und private kreative Arbeiten präsentieren kann.

Mir war wichtig, dass die Website meine Persönlichkeit im Design widerspiegelt und nicht wie ein klassisches Portfolio-Template aussieht. Gleichzeitig wollte ich eine langfristig nutzbare Website entwickeln, die ich auch nach dem Studium selbstständig pflegen und erweitern kann.

**Live-Website:** [angelina-fruehwirth.ch](https://angelina-fruehwirth.ch/)

## 2. Gestaltungskonzept

Zu Beginn habe ich mich mit meiner eigenen visuellen Identität auseinandergesetzt. Gestalterisch wollte ich eine Mischung aus modernem Editorial Design, Streetstyle und einer gewissen Verspieltheit schaffen.

Charakteristisch für mein Design sind grosse, markante Überschriften, asymmetrische Bildkompositionen, überlagernde Elemente und mein selbstgezeichnetes Graffiti-Logo mit meinen Initialen AF. Gleichzeitig sorgen grosszügige Abstände und eine reduzierte Farbpalette für Ruhe.

Um die Website etwas lebendiger zu gestalten, habe ich zusätzlich einen individuellen Cursor und einen animierten Lauftext integriert. Diese Elemente sollen dem eher klaren Design etwas Dynamik und Persönlichkeit verleihen, ohne die Website zu überladen.

**Farbpalette**

- Vino – #381932
- Creme – #FFF3E6
- Sky – #B5C5D4
- Grey – #A09F9F

**Typografie**

- Special Gothic Expanded One für Headlines
- Poppins für Fliesstexte und weitere Textelemente

## 3. Technische Umsetzung

Als technische Grundlage diente das im Unterricht zur Verfügung gestellte WordPress-Boilerplate sowie die dazugehörigen Videos von Lea. Das Boilerplate habe ich entsprechend meinen gestalterischen und funktionalen Anforderungen erweitert und angepasst.

**Verwendete Technologien und Tools**

- WordPress als Content-Management-System
- Carbon Fields für individuelle Backend-Felder
- PHP für die dynamische Ausgabe und Verarbeitung der Inhalte
- CSS für das Styling, Responsive Design und Animationen
- JavaScript für interaktive Elemente
- Figma für die visuelle Konzeption
- GitHub für die Versionsverwaltung
- Infomaniak für das Hosting
- ChatGPT als Unterstützung bei der Programmierung und Fehlersuche

**Modularer Aufbau**

Ein wichtiger Bestandteil meiner Website ist der modulare Aufbau. Anstatt sämtliche Inhalte fix im Code zu hinterlegen, habe ich verschiedene Inhaltsmodule erstellt, die ich im WordPress-Backend flexibel hinzufügen, bearbeiten und anordnen kann.

Dazu gehören:

- Hero Startseite
- Hero Projektdetailseite
- Seiteneinleitung mit freigestelltem Bild
- Kuratierte Projektübersicht für die Startseite
- Automatische Übersicht aller Projekte im Grid
- Textabschnitt
- Zitat
- Bild & Text
- Einzelbild
- Bildergalerie mit Pagination
- YouTube-Video
- Kontaktformular
- Animierter Lauftext

Dabei habe ich zwischen seitenspezifischen, projektspezifischen und universell einsetzbaren Modulen unterschieden.

**Zusätzliche Funktionalitäten**

Neben den klassischen Inhaltsmodulen habe ich verschiedene interaktive und funktionale Elemente umgesetzt:

- Responsives Burger-Menü
- Individueller Cursor mit Hover-Effekt und automatischem Farbwechsel in definierten Bereichen
- Bildergalerie mit Pagination und Swipe-Funktion
- Funktionierendes Kontaktformular mit eigener PHP-Verarbeitung und E-Mail-Versand
- Dynamische Zeichenzähler innerhalb des Kontaktformulars
- Animierter Lauftext mit individuell einstellbarer Geschwindigkeit und Laufrichtung

Sämtliche zusätzlichen Funktionalitäten wurden ohne die Installation weiterer WordPress-Plugins umgesetzt.

## 4. Entwicklungsprozess

**Phase 1 – Konzeption und Design**

Zu Beginn habe ich mir Gedanken darüber gemacht, wie ich mich und meine Arbeiten präsentieren möchte. Daraus entstanden meine visuelle Identität, die Farbpalette, die Typografie und erste Layouts in Figma.

**Phase 2 – Technische Grundlagen**

Anschliessend habe ich mich mit der Struktur des WordPress-Boilerplates auseinandergesetzt und die Videos von Lea durchgearbeitet. Damit habe ich mir mal eine Grundlage für die Website eingerichtet, um von diesem Punkt aus dann selbst weiterzumachen.

**Phase 3 – Entwicklung der Inhaltsmodule**

Ich habe die einzelnen Module Schritt für Schritt entwickelt. Dabei bin ich grundsätzlich immer nach demselben Prinzip vorgegangen:

1. Felder im Backend definieren
2. Backend testen und Testinhalte erfassen
3. Daten für das Frontend aufbereiten, falls notwendig
4. Entsprechendes PHP-Template erstellen
5. Modul mit CSS gestalten
6. Darstellung und Funktion überprüfen

Während der Umsetzung habe ich die Struktur teilweise nochmals überarbeitet, da mir aufgefallen ist, dass gewisse Felder doppelt vorhanden waren oder das Backend kompliziert und unübersichtlich wurde.

**Phase 4 – Navigation und weitere Funktionen**

Nachdem die grundlegenden Seiten und Module funktionierten (wohoo), habe ich mich mit der Navigation, dem mobilen Burger-Menü, dem Footer, den Social-Media-Verlinkungen und dem Favicon beschäftigt. Zudem habe ich die Seiten für Datenschutz und Impressum erstellt. Die Texte hierfür habe ich mir von ChatGPT recherchieren und anschliessend generieren lassen.

**Phase 5 – Responsive Design**

Ein relativ grosser Teil der Umsetzung bestand darin, die Website für verschiedene Bildschirmgrössen zu optimieren. Ich habe die einzelnen Seiten in den Entwicklertools des Browsers überprüft und die CSS-Regeln schrittweise angepasst. Besonders die Über-mich-Seite und die Projektübersicht benötigten mehrere Überarbeitungen, da die freigestellten Bilder je nach Bildschirmgrösse unterschiedlich mit den Texten interagierten.

**Phase 6 – Funktionale Umsetzung des Kontaktformulars**

Nachdem das Kontaktformular visuell bereits umgesetzt war, habe ich mich an die funktionale Umsetzung gewagt. Hierfür habe ich eine eigene PHP-Verarbeitung erstellt, welche die eingegebenen Daten überprüft und die Nachricht über die WordPress-Funktion `wp_mail()` an meine E-Mail-Adresse weiterleitet.

Die Empfängeradresse habe ich als globales Feld im WordPress-Backend hinterlegt, damit ich diese jederzeit ändern kann und sie nicht direkt im öffentlich zugänglichen GitHub-Repository steht.

Zusätzlich habe ich verschiedene Sicherheitsmassnahmen integriert, darunter ein Honeypot-Feld zur Erkennung einfacher Spam-Bots, einen Sicherheits-Token (Nonce), eine serverseitige Validierung der Eingaben und eine zeitliche Begrenzung für das Absenden weiterer Nachrichten.

Für die Felder Betreff und Nachricht habe ich zudem dynamische Zeichenzähler mit JavaScript umgesetzt. Nach dem Absenden erhält die Person eine entsprechende Erfolgs- oder Fehlermeldung.

Zu meiner Freude hat der Mailversand tatsächlich funktioniert! Die erste Testnachricht landete zwar im Junk-Ordner, aber sie kam an und ich konnte sogar direkt darauf antworten. Auch diese Antwort wurde erfolgreich zugestellt.

**Phase 7 – Interaktive und gestalterische Feinheiten**

Nachdem die Website grundsätzlich funktionierte, wollte ich ihr noch etwas mehr Persönlichkeit verleihen.

Dafür habe ich zunächst einen individuellen Cursor mit JavaScript und CSS umgesetzt. Dieser erscheint als ausgefüllter Kreis und verändert sich beim Überfahren bestimmter Elemente zu einem transparenten Kreis mit einer Kontur. Je nach definiertem Hintergrundbereich wechselt er zudem zwischen Vino und Creme. Bei Eingabefeldern bleibt der normale Cursor erhalten.

Das statische Zitat auf der Startseite fand ich irgendwann etwas langweilig. Deshalb kam mir die Idee, stattdessen einen animierten Lauftext einzubauen. Dieser bewegt sich kontinuierlich über die gesamte Bildschirmbreite und trennt die einzelnen Wörter automatisch durch Sterne.

Auch hierfür habe ich ein eigenes Inhaltsmodul erstellt, bei welchem ich den Text, die Geschwindigkeit und die Laufrichtung direkt im WordPress-Backend definieren kann. Die Animation selbst funktioniert ausschliesslich mit CSS, was mich ehrlich gesagt etwas überrascht hat, da ich mit einer aufwändigeren Umsetzung gerechnet hatte.

## 5. Schwierigkeiten und Herausforderungen

**Verständnis der Boilerplate-Struktur**

Zu Beginn fiel es mir schwer, den Überblick über die verschiedenen Dateien und deren Funktionen zu behalten. Besonders das Zusammenspiel zwischen Carbon Fields, der Datenaufbereitung und den PHP-Templates war für mich nicht direkt verständlich. Es sah für mich am Anfang aus wie ein «Code-Sumpf», aber dank der tollen Videos von Lea hatte ich den Dreh ziemlich schnell raus.

**PHP und Syntaxfehler**

Bei der Erstellung neuer Module kam es immer wieder zu kleineren Syntaxfehlern, beispielsweise durch fehlende Zeichen oder fehlerhafte Methodenverkettungen. Das führte jeweils dazu, dass meine Website einen Fatal Error warf und mir beim ersten Mal einen ziemlichen Schock verpasste. Dadurch habe ich aber gelernt, Änderungen schrittweise vorzunehmen, die Funktion regelmässig zu überprüfen und Ruhe zu bewahren :)

**Struktur des WordPress-Backends**

Während der Entwicklung wurde mein Backend zunehmend unübersichtlich. Teilweise waren Felder doppelt vorhanden oder Inhalte konnten nicht so flexibel eingesetzt werden, wie ich es wollte. Deshalb habe ich die Struktur nochmals überarbeitet und die Inhaltsmodule für normale Seiten und Projekte voneinander getrennt. Dadurch wurde das Backend deutlich übersichtlicher und flexibler.

**Responsive Bild-Text-Kompositionen**

Die grösste gestalterische Herausforderung war für mich die responsive Umsetzung der freigestellten Bilder auf der Über-mich-Seite und der Projektübersicht. Auf Desktop funktionierten die überlagernden Bild-Text-Kompositionen gut. Auf Mobile wirkten die Bilder hingegen zunächst verloren und hatten kaum noch eine Verbindung zur Überschrift. Bei gewissen Tablet-Grössen überlagerten die Bilder sogar den Fliesstext, wodurch dieser nicht mehr vollständig lesbar war. Ich habe deshalb verschiedene Bildpositionen, Grössen, Abstände und Überlagerungen ausprobiert. Für die Tablet-Ansicht wurde schliesslich eine eigene Layoutlösung definiert.

**Burger-Menü und Browser-Cache**

Das mobile Burger-Menü war zunächst sichtbar, reagierte aber nicht wie gewünscht auf einen Klick. Bei der Fehlersuche spielte auch der Browser-Cache eine Rolle. Dadurch wurde mir bewusst, dass nicht jeder vermeintliche Programmierfehler tatsächlich im Code liegen muss und es sich lohnt, auch den Cache zu überprüfen.

**Unterschiedlich lange Inhalte**

Da meine Website dynamisch über WordPress befüllt wird, müssen die Layouts auch mit unterschiedlich langen Texten und Projekttiteln funktionieren. Bei längeren Projekttiteln entstanden teilweise unschöne Zeilenumbrüche. Deshalb habe ich die Schriftgrössen und das Umbruchverhalten entsprechend angepasst.

**Kontaktformular und Sicherheit**

Die visuelle Umsetzung des Kontaktformulars war vergleichsweise unkompliziert. Die funktionale Umsetzung jedoch liess bei mir zunächst die Alarmglocken läuten und es tauchten Fragen auf wie «Welche E-Mail-Adresse nutze ich hierfür?», «Wie mache ich das, dass mir nicht ständig irgendwelche Bots schreiben?» oder «Wie sieht es mit dem Datenschutz aus, ändert sich da etwas?».

Aus diesem Grund habe ich mich bewusst dazu entschieden, das Formular erst zu aktivieren, nachdem ich mich mit diesen Punkten auseinandergesetzt hatte.

Eine weitere Herausforderung bestand darin, das Formular ohne ein zusätzliches Plugin funktionsfähig zu machen. Dabei musste ich mich mit der Verarbeitung von Formulardaten, der Validierung von Eingaben, verschiedenen Sicherheitsmassnahmen und dem eigentlichen E-Mail-Versand beschäftigen. Schlussendlich konnte ich das Formular erfolgreich in Betrieb nehmen. Die Wirksamkeit des Spamschutzes im langfristigen Betrieb bleibt noch abzuwarten.

**Custom Cursor und Nutzerfreundlichkeit**

Beim Custom Cursor musste ich darauf achten, dass dieser nicht nur cool aussieht, sondern die Bedienung der Website auch nicht erschwert. Besonders wichtig war mir, dass er sich ohne spürbare Verzögerung bewegt, auf unterschiedlichen Hintergrundfarben sichtbar bleibt und bei Formularfeldern den normalen Cursor nicht ersetzt.

Zudem musste ich berücksichtigen, dass ein solcher Cursor auf Touch-Geräten keinen Sinn macht und bei aktivierter Systemeinstellung für reduzierte Bewegung deaktiviert werden sollte.

## 6. Learnings

**Modulares Denken**

Eines meiner wichtigsten Learnings war, wie sinnvoll ein modularer Aufbau einer Website ist. Anfangs habe ich stärker in einzelnen Seiten gedacht. Im Verlauf des Projekts wurde mir bewusst, dass es langfristig viel sinnvoller ist, wiederverwendbare Komponenten zu entwickeln. Dadurch kann ich meine Website später einfacher erweitern, ohne für jede neue Seite oder jedes neue Projekt erneut programmieren zu müssen.

**Zusammenspiel von Backend und Frontend**

Durch die Arbeit mit WordPress und Carbon Fields habe ich besser verstanden, wie Inhalte im Backend erfasst, verarbeitet und im Frontend dynamisch ausgegeben werden. Mir wurde auch bewusst, dass eine gute Website nicht nur für die Besucher:innen funktionieren muss, sondern auch für die Person, die sie später pflegt.

**Design und technische Umsetzung**

Während der Umsetzung wurde mir bewusst, dass nicht alles, was in Figma gut aussieht, automatisch auch im Browser funktioniert und nutzerfreundlich ist. Eine Website muss mit unterschiedlichen Bildschirmgrössen, Textlängen und Bildformaten umgehen können. Das hat mir geholfen, meine gestalterischen Entscheidungen auch aus einer technischen Perspektive zu betrachten.

**Funktionalität und Sicherheit**

Insbesondere durch die Umsetzung des Kontaktformulars habe ich gelernt, dass hinter einem scheinbar simplen Formular deutlich mehr steckt als ein paar Eingabefelder und ein Senden-Button. Die Daten müssen nicht nur verarbeitet und weitergeleitet, sondern auch überprüft und vor Missbrauch geschützt werden.

Zudem wurde mir durch die Arbeit mit einem öffentlichen GitHub-Repository bewusst, dass sensible Informationen und Zugangsdaten nicht einfach im Code hinterlegt werden sollten.

**Animationen und Interaktivität**

Durch die Umsetzung des Custom Cursors und des animierten Lauftexts habe ich mich intensiver mit den Möglichkeiten von CSS und JavaScript auseinandergesetzt. Dabei habe ich gelernt, dass sich gewisse Animationen bereits mit relativ wenig Code und teilweise sogar ganz ohne JavaScript umsetzen lassen.

Gleichzeitig wurde mir bewusst, dass solche Elemente nicht nur aus einer gestalterischen Perspektive betrachtet werden sollten, sondern auch hinsichtlich Nutzerfreundlichkeit und Barrierefreiheit.

**KI als Unterstützung**

Während der Entwicklung habe ich ChatGPT regelmässig als Unterstützung genutzt, insbesondere bei der Erstellung und Anpassung von Code, der Fehlersuche und der Optimierung des Responsive Designs. Dabei habe ich gemerkt, dass KI zwar sehr hilfreich sein kann, vorgeschlagene Lösungen aber nicht immer direkt funktionieren oder das gewünschte gestalterische Ergebnis liefern. Viele Anpassungen mussten mehrfach getestet und präzisiert werden. Die Manuals von Lea waren aber eine grosse Hilfe.

## 7. Persönliches Fazit

Rückblickend ist aus dem ursprünglichen Vorhaben, ein eigenes Portfolio zu erstellen, ein deutlich umfangreicheres Projekt geworden. Während der Umsetzung kamen immer wieder neue Ideen hinzu, die ich gerne ausprobieren und integrieren wollte.

Besonders cool finde ich, dass ich nun nicht einfach eine statische Website habe, sondern ein Portfolio, welches ich langfristig selbstständig pflegen und erweitern kann. Durch den modularen Aufbau habe ich eine Grundlage geschaffen, auf der ich auch nach dem Studium weiter aufbauen kann.

Obwohl mich der Code zwischendurch einige Nerven gekostet hat, hat es mir Spass gemacht, zu sehen, wie aus meinen gestalterischen Ideen Schritt für Schritt eine tatsächlich funktionierende Website entstanden ist.