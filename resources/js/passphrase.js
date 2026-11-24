/**
 * Curated list of 500 short, unambiguous German everyday words for readable
 * Diceware-style passphrases (`Word1-Word2-Word3-Word4-NN`).
 *
 * Security rests on `window.crypto.getRandomValues()` over a 500^4 * 100
 * search space (~42.5 bits of entropy), not on keeping this list secret.
 */
export const PASSPHRASE_WORDS = [
    // 1. Natur & Bäume (25)
    'Birke', 'Eiche', 'Linde', 'Tanne', 'Buche', 'Erle', 'Weide', 'Kiefer', 'Ahorn', 'Pappel',
    'Fichte', 'Ulme', 'Esche', 'Kastanie', 'Palme', 'Moos', 'Farn', 'Rinde', 'Wurzel', 'Zweig',
    'Krone', 'Laub', 'Nadel', 'Zapfen', 'Wald',

    // 2. Blumen & Garten (25)
    'Rose', 'Tulpe', 'Lilie', 'Nelke', 'Malve', 'Aster', 'Dahlie', 'Mohn', 'Klee', 'Distel',
    'Flieder', 'Jasmin', 'Lavendel', 'Krokus', 'Narzisse', 'Veilchen', 'Garten', 'Beet', 'Rasen', 'Hecke',
    'Zaun', 'Laube', 'Blatt', 'Knospe', 'Blüte',

    // 3. Küche & Backen (25)
    'Kuchen', 'Torte', 'Brot', 'Semmel', 'Brezel', 'Zopf', 'Keks', 'Waffel', 'Pfanne', 'Topf',
    'Kelle', 'Sieb', 'Teller', 'Schale', 'Messer', 'Gabel', 'Löffel', 'Herd', 'Ofen', 'Teig',
    'Mehl', 'Zucker', 'Salz', 'Butter', 'Sahne',

    // 4. Obst & Gemüse (25)
    'Apfel', 'Birne', 'Kirsche', 'Pflaume', 'Zwetschge', 'Pfirsich', 'Traube', 'Beere', 'Melone', 'Zitrone',
    'Orange', 'Banane', 'Quitte', 'Nuss', 'Mandel', 'Möhre', 'Gurke', 'Tomate', 'Bohne', 'Erbse',
    'Kohl', 'Zwiebel', 'Kürbis', 'Salat', 'Radieschen',

    // 5. Getränke & Genuss (25)
    'Kaffee', 'Kakao', 'Milch', 'Wasser', 'Saft', 'Most', 'Schorle', 'Sirup', 'Honig', 'Marmelade',
    'Tasse', 'Kanne', 'Becher', 'Krug', 'Glas', 'Praline', 'Schokolade', 'Vanille', 'Zimt', 'Kardamom',
    'Pfeffer', 'Majoran', 'Thymian', 'Salbei', 'Minze',

    // 6. Wetter & Jahreszeiten (25)
    'Sonne', 'Wolke', 'Regen', 'Schnee', 'Frost', 'Eis', 'Tau', 'Nebel', 'Wind', 'Brise',
    'Sturm', 'Donner', 'Blitz', 'Hagel', 'Reif', 'Frühling', 'Sommer', 'Herbst', 'Winter', 'Wärme',
    'Kühle', 'Himmel', 'Stern', 'Mond', 'Regenbogen',

    // 7. Tiere & Vögel (25)
    'Amsel', 'Drossel', 'Fink', 'Star', 'Meise', 'Spatz', 'Taube', 'Schwalbe', 'Storch', 'Kranich',
    'Ente', 'Gans', 'Schwan', 'Eule', 'Specht', 'Hund', 'Katze', 'Maus', 'Igel', 'Hase',
    'Fuchs', 'Reh', 'Hirsch', 'Biene', 'Falter',

    // 8. Haus & Gemütlichkeit (25)
    'Stube', 'Tisch', 'Stuhl', 'Bank', 'Sofa', 'Sessel', 'Kissen', 'Decke', 'Teppich', 'Vorhang',
    'Fenster', 'Türe', 'Klinke', 'Dach', 'Giebel', 'Kamin', 'Kachel', 'Lampe', 'Kerze', 'Flamme',
    'Treppe', 'Flur', 'Keller', 'Balkon', 'Terrasse',

    // 9. Musik & Kultur (25)
    'Lied', 'Melodie', 'Takt', 'Klang', 'Ton', 'Chor', 'Oper', 'Walzer', 'Polka', 'Marsch',
    'Geige', 'Flöte', 'Klavier', 'Orgel', 'Harfe', 'Laute', 'Trommel', 'Glocke', 'Bühne', 'Vorstellung',
    'Konzert', 'Platte', 'Radio', 'Reim', 'Gedicht',

    // 10. Handwerk & Hobby (25)
    'Stickgarn', 'Faden', 'Wolle', 'Garn', 'Stoff', 'Seide', 'Leinen', 'Knopf', 'Saum', 'Muster',
    'Schere', 'Pinsel', 'Farbe', 'Leinwand', 'Kreide', 'Hammer', 'Nagel', 'Zange', 'Säge', 'Hobel',
    'Feile', 'Leim', 'Brett', 'Balken', 'Werkbank',

    // 11. Reise & Ausflug (25)
    'Weg', 'Pfad', 'Steg', 'Brücke', 'Straße', 'Gasse', 'Platz', 'Allee', 'Markt', 'Dorf',
    'Stadt', 'Burg', 'Schloss', 'Turm', 'Kirche', 'Mühle', 'Bahn', 'Zug', 'Schiff', 'Boot',
    'Fähre', 'Rad', 'Koffer', 'Karte', 'Kompass',

    // 12. Zeit & Tage (25)
    'Morgen', 'Mittag', 'Abend', 'Nacht', 'Dämmerung', 'Tag', 'Woche', 'Monat', 'Jahr', 'Stunde',
    'Minute', 'Montag', 'Dienstag', 'Mittwoch', 'Freitag', 'Samstag', 'Sonntag', 'Januar', 'April', 'Mai',
    'Juni', 'Juli', 'August', 'Oktober', 'Pause',

    // 13. Farben & Licht (25)
    'Rot', 'Blau', 'Grün', 'Gelb', 'Weiß', 'Braun', 'Grau', 'Gold', 'Silber', 'Kupfer',
    'Bernstein', 'Purpur', 'Rosa', 'Türkis', 'Ocker', 'Licht', 'Glanz', 'Schein', 'Funken', 'Strahl',
    'Schatten', 'Dunkel', 'Helle', 'Schimmer', 'Farbton',

    // 14. Kleidung & Wärme (25)
    'Hut', 'Mütze', 'Schal', 'Mantel', 'Jacke', 'Weste', 'Hemd', 'Bluse', 'Kleid', 'Rock',
    'Hose', 'Socke', 'Strumpf', 'Schuh', 'Stiefel', 'Pantoffel', 'Kragen', 'Ärmel', 'Tasche', 'Gürtel',
    'Tuch', 'Krawatte', 'Brosche', 'Brille', 'Schirm',

    // 15. Bücher & Schreiben (25)
    'Buch', 'Heft', 'Kapitel', 'Seite', 'Zeile', 'Wort', 'Satz', 'Brief', 'Post', 'Marke',
    'Siegel', 'Tinte', 'Feder', 'Stift', 'Bleistift', 'Füller', 'Block', 'Notiz', 'Zettel', 'Album',
    'Chronik', 'Roman', 'Märchen', 'Fabel', 'Rätsel',

    // 16. Landschaft & Wasser (25)
    'Berg', 'Hügel', 'Tal', 'Wiese', 'Feld', 'Acker', 'Weideplatz', 'Heide', 'Moor', 'Fels',
    'Stein', 'Kiesel', 'Sand', 'Bach', 'Fluss', 'Strom', 'See', 'Teich', 'Quelle', 'Brunnen',
    'Ufer', 'Strand', 'Insel', 'Bucht', 'Küste',

    // 17. Freundlichkeit & Gefühle (25)
    'Freude', 'Ruhe', 'Frieden', 'Glück', 'Dank', 'Trost', 'Mut', 'Kraft', 'Hoffnung', 'Treue',
    'Herzensgut', 'Lachen', 'Lächeln', 'Gruß', 'Wink', 'Besuch', 'Nachbar', 'Freund', 'Runde', 'Kreis',
    'Heimat', 'Geborgen', 'Herz', 'Seele', 'Sinn',

    // 18. Alltag & Gegenstände (25)
    'Uhr', 'Zeiger', 'Wecker', 'Spiegel', 'Kamm', 'Bürste', 'Seife', 'Handtuch', 'Korb', 'Eimer',
    'Besen', 'Schaufel', 'Harke', 'Gießkanne', 'Leiter', 'Schlüssel', 'Riegel', 'Klingel', 'Kiste', 'Truhe',
    'Dose', 'Flasche', 'Deckel', 'Korken', 'Kette',

    // 19. Feste & Tradition (25)
    'Fest', 'Feier', 'Kranz', 'Strauß', 'Schleife', 'Geschenk', 'Grußkarte', 'Kerzenschein', 'Advent', 'Ostern',
    'Pfingsten', 'Ernte', 'Kirmes', 'Umzug', 'Reigen', 'Tanz', 'Jubel', 'Wunsch', 'Segen', 'Toast',
    'Mahlzeit', 'Vesper', 'Picknick', 'Ausflug', 'Spaziergang',

    // 20. Positive Eigenschaften (25)
    'Warm', 'Sanft', 'Ruhig', 'Hell', 'Klar', 'Frisch', 'Mild', 'Leise', 'Froh', 'Heiter',
    'Echt', 'Treu', 'Wach', 'Klug', 'Fein', 'Zart', 'Stark', 'Festlich', 'Bunt', 'Satt',
    'Rund', 'Weich', 'Glatt', 'Stolz', 'Frei',
];

/**
 * Return an unbiased random integer in [0, maxExclusive) using Web Crypto.
 */
function cryptoRandomInt(maxExclusive) {
    const cryptoApi = window.crypto || window.msCrypto;
    if (!cryptoApi || typeof cryptoApi.getRandomValues !== 'function') {
        throw new Error('Web Crypto API is unavailable.');
    }

    const range = 0x100000000;
    const limit = range - (range % maxExclusive);
    const buffer = new Uint32Array(1);

    let value;
    do {
        cryptoApi.getRandomValues(buffer);
        value = buffer[0];
    } while (value >= limit);

    return value % maxExclusive;
}

/**
 * Generate a readable passphrase of 4 random words and a 2-digit number
 * separated by hyphens (e.g. "Birke-Tasse-Sonne-Wald-47").
 */
export function generatePassphrase() {
    const words = [];
    for (let i = 0; i < 4; i += 1) {
        words.push(PASSPHRASE_WORDS[cryptoRandomInt(PASSPHRASE_WORDS.length)]);
    }
    const twoDigits = String(cryptoRandomInt(100)).padStart(2, '0');

    return `${words.join('-')}-${twoDigits}`;
}
