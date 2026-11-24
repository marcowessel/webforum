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

const NICKNAME_PREFIXES = [
    // Block 1 (25)
    'Gartenfreund', 'Kräuterfee', 'Sonntagsleser', 'Kaffeefreund', 'Wanderlust',
    'Sternengucker', 'Bücherwurm', 'Teetrinker', 'Backstube', 'Waldspazierer',
    'Blumenfreund', 'Morgengruß', 'Abendruhe', 'Holzwerk', 'Liedermund',
    'Vogelfreund', 'Kuchenfan', 'Naturfreund', 'Rätselfuchs', 'Geschichtenfreund',
    'Sonnenschein', 'Heimatfreund', 'Plauderfreund', 'Gemütlich', 'Kerzenschein',
    // Block 2: Natur & Bäume (25)
    'Birken', 'Linden', 'Tannen', 'Eichen', 'Buchen',
    'Ahorn', 'Erlen', 'Weiden', 'Kiefern', 'Fichten',
    'Ulmen', 'Eschen', 'Kastanien', 'Pappel', 'Moos',
    'Farn', 'Wald', 'Forst', 'Hain', 'Wipfel',
    'Zweig', 'Laub', 'Grün', 'Wurzel', 'Rinden',
    // Block 3: Blumen & Garten (25)
    'Rosen', 'Tulpen', 'Lilien', 'Nelken', 'Malven',
    'Astern', 'Dahlien', 'Mohn', 'Klee', 'Flieder',
    'Jasmin', 'Lavendel', 'Krokus', 'Narzissen', 'Veilchen',
    'Garten', 'Beeten', 'Rasen', 'Hecken', 'Lauben',
    'Blüten', 'Knospen', 'Kräuter', 'Salbei', 'Minz',
    // Block 4: Küche & Backen (25)
    'Apfel', 'Birnen', 'Kirsch', 'Pflaumen', 'Pfirsich',
    'Trauben', 'Beeren', 'Zitronen', 'Orangen', 'Quitten',
    'Mandel', 'Nuss', 'Honig', 'Zimt', 'Vanille',
    'Kuchen', 'Torten', 'Brot', 'Brezel', 'Keks',
    'Waffel', 'Sahne', 'Butter', 'Mehl', 'Zucker',
    // Block 5: Getränke & Gemütlichkeit (25)
    'Kaffee', 'Kakao', 'Tee', 'Milch', 'Saft',
    'Most', 'Sirup', 'Tassen', 'Kannen', 'Becher',
    'Stuben', 'Tisch', 'Sessel', 'Sofa', 'Kissen',
    'Decken', 'Kamin', 'Lampen', 'Fenster', 'Dach',
    'Giebel', 'Balkon', 'Terrassen', 'Flur', 'Heim',
    // Block 6: Wetter & Jahreszeiten (25)
    'Sonnen', 'Wolken', 'Regen', 'Schnee', 'Frost',
    'Tau', 'Nebel', 'Wind', 'Brisen', 'Himmel',
    'Stern', 'Mond', 'Morgen', 'Mittag', 'Abend',
    'Nacht', 'Frühling', 'Sommer', 'Herbst', 'Winter',
    'Wärme', 'Glanz', 'Licht', 'Funken', 'Strahl',
    // Block 7: Musik, Bücher & Handwerk (25)
    'Lieder', 'Melodie', 'Klang', 'Ton', 'Chor',
    'Geigen', 'Flöten', 'Klavier', 'Orgel', 'Harfen',
    'Glocken', 'Reim', 'Gedicht', 'Bücher', 'Seiten',
    'Brief', 'Tinte', 'Feder', 'Album', 'Chronik',
    'Märchen', 'Wolle', 'Garn', 'Leinen', 'Seiden',
    // Block 8: Landschaft & Ausflug (25)
    'Berg', 'Hügel', 'Tal', 'Wiesen', 'Feld',
    'Heide', 'Moor', 'Felsen', 'Stein', 'Kiesel',
    'Bach', 'Fluss', 'Strom', 'See', 'Teich',
    'Quellen', 'Brunnen', 'Ufer', 'Strand', 'Insel',
    'Bucht', 'Küsten', 'Wander', 'Pfad', 'Brücken',
    // Block 9: Freundliche Eigenschaften & Gefühle (25)
    'Froh', 'Heiter', 'Sanft', 'Ruhig', 'Hell',
    'Klar', 'Warm', 'Mild', 'Leise', 'Echt',
    'Treu', 'Wach', 'Klug', 'Fein', 'Stark',
    'Bunt', 'Stolz', 'Frei', 'Herz', 'Friedens',
    'Glücks', 'Hoffnungs', 'Freuden', 'Dank', 'Trost',
];

const NICKNAME_NOUNS = [
    // Block 1 (25)
    'Birke', 'Linde', 'Tanne', 'Eiche', 'Rose',
    'Tulpe', 'Amsel', 'Meise', 'Fink', 'Sonne',
    'Wolke', 'Brise', 'Quelle', 'Wiese', 'Garten',
    'Tasse', 'Kanne', 'Kuchen', 'Honig', 'Apfel',
    'Kirsche', 'Flieder', 'Lavendel', 'Stern', 'Wald',
    // Block 2: Bäume & Pflanzen (25)
    'Buche', 'Erle', 'Weide', 'Kiefer', 'Ahorn',
    'Pappel', 'Fichte', 'Ulme', 'Esche', 'Kastanie',
    'Moos', 'Farn', 'Zweig', 'Krone', 'Blatt',
    'Knospe', 'Blüte', 'Lilie', 'Nelke', 'Malve',
    'Aster', 'Dahlie', 'Mohn', 'Klee', 'Veilchen',
    // Block 3: Vögel & Tiere (25)
    'Drossel', 'Star', 'Spatz', 'Taube', 'Schwalbe',
    'Storch', 'Kranich', 'Ente', 'Gans', 'Schwan',
    'Eule', 'Specht', 'Rotkehlchen', 'Zaunkönig', 'Kleiber',
    'Igel', 'Hase', 'Fuchs', 'Reh', 'Hirsch',
    'Biene', 'Hummel', 'Falter', 'Libelle', 'Marienkäfer',
    // Block 4: Küche, Backen & Obst (25)
    'Birne', 'Pflaume', 'Zwetschge', 'Pfirsich', 'Traube',
    'Beere', 'Melone', 'Zitrone', 'Orange', 'Quitte',
    'Mandel', 'Nuss', 'Torte', 'Brot', 'Semmel',
    'Brezel', 'Zopf', 'Keks', 'Waffel', 'Vanille',
    'Zimt', 'Minze', 'Salbei', 'Thymian', 'Majoran',
    // Block 5: Stübchen & Gemütlichkeit (25)
    'Stube', 'Tisch', 'Stuhl', 'Bank', 'Sofa',
    'Sessel', 'Kissen', 'Decke', 'Teppich', 'Fenster',
    'Türe', 'Dach', 'Giebel', 'Kamin', 'Lampe',
    'Kerze', 'Flamme', 'Balkon', 'Terrasse', 'Becher',
    'Krug', 'Glas', 'Schale', 'Teller', 'Laube',
    // Block 6: Musik, Bücher & Handwerk (25)
    'Lied', 'Melodie', 'Klang', 'Geige', 'Flöte',
    'Klavier', 'Harfe', 'Glocke', 'Reim', 'Gedicht',
    'Buch', 'Heft', 'Seite', 'Brief', 'Feder',
    'Album', 'Chronik', 'Märchen', 'Fabel', 'Rätsel',
    'Wolle', 'Faden', 'Muster', 'Schleife', 'Kranz',
    // Block 7: Landschaft & Ausflug (25)
    'Berg', 'Hügel', 'Tal', 'Feld', 'Heide',
    'Fels', 'Stein', 'Kiesel', 'Bach', 'Fluss',
    'Strom', 'See', 'Teich', 'Brunnen', 'Ufer',
    'Strand', 'Insel', 'Bucht', 'Küste', 'Pfad',
    'Steg', 'Brücke', 'Allee', 'Mühle', 'Turm',
    // Block 8: Wetter, Licht & Zeit (25)
    'Regen', 'Schnee', 'Tau', 'Nebel', 'Wind',
    'Himmel', 'Mond', 'Regenbogen', 'Morgen', 'Abend',
    'Frühling', 'Sommer', 'Herbst', 'Winter', 'Wärme',
    'Licht', 'Glanz', 'Schein', 'Funken', 'Strahl',
    'Schimmer', 'Sternbild', 'Horizont', 'Tag', 'Pause',
    // Block 9: Freundliche Rollen & Gefühle (25)
    'Freund', 'Nachbar', 'Runde', 'Kreis', 'Heimat',
    'Freude', 'Ruhe', 'Frieden', 'Glück', 'Dank',
    'Trost', 'Mut', 'Kraft', 'Hoffnung', 'Treue',
    'Lachen', 'Lächeln', 'Gruß', 'Besuch', 'Herz',
    'Seele', 'Gefährte', 'Bote', 'Sammler', 'Gucker',
];

/**
 * Generate a friendly, easy-to-remember nickname suggestion without hyphens
 * (e.g. "HeimatfreundLavendel61" or "GartenfreundBirke") using Web Crypto randomness.
 */
export function generateNickname() {
    const prefix = NICKNAME_PREFIXES[cryptoRandomInt(NICKNAME_PREFIXES.length)];
    const noun = NICKNAME_NOUNS[cryptoRandomInt(NICKNAME_NOUNS.length)];
    const suffix = cryptoRandomInt(10) === 0 ? '' : String(cryptoRandomInt(10000));

    return `${prefix}${noun}${suffix}`;
}

/**
 * Generate a readable passphrase of 4 distinct random words and a 2-digit number
 * separated by hyphens (e.g. "Birke-Tasse-Sonne-Wald-47").
 */
export function generatePassphrase() {
    const words = [];
    while (words.length < 4) {
        const candidate = PASSPHRASE_WORDS[cryptoRandomInt(PASSPHRASE_WORDS.length)];
        if (!words.includes(candidate)) {
            words.push(candidate);
        }
    }
    const twoDigits = String(cryptoRandomInt(100)).padStart(2, '0');

    return `${words.join('-')}-${twoDigits}`;
}
