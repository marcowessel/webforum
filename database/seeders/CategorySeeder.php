<?php

namespace Database\Seeders;

use App\Enums\CategoryColor;
use App\Enums\CategoryIcon;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the 12 curated discussion tables ("Plaudertische") with stable route slugs.
     */
    public function run(): void
    {
        $tables = [
            [
                'sort_order' => 1,
                'name' => 'Plauderecke & Alltagspläuschchen',
                'slug' => 'plauderecke-alltagsplaeuschchen',
                'tag' => 'Gemütlicher Empfang',
                'color' => CategoryColor::Amber,
                'icon' => CategoryIcon::Coffee,
                'description' => 'Wie war dein Tag? Worüber hast du dich heute gefreut? Unser offener Tisch für herzliche Grüße und kleine Erzählungen zwischendurch.',
            ],
            [
                'sort_order' => 2,
                'name' => 'Schatzkästchen der Erinnerungen',
                'slug' => 'schatzkaestchen-der-erinnerungen',
                'tag' => 'Damals & Heute',
                'color' => CategoryColor::Terracotta,
                'icon' => CategoryIcon::Chest,
                'description' => 'Geschichten aus der Kindheit und Jugend, alte Berufe, das erste eigene Radio, Schulwege und unvergessene Erlebnisse von früher.',
            ],
            [
                'sort_order' => 3,
                'name' => 'Häuschen, Gärtchen & Werkbank',
                'slug' => 'haeuschen-gaertchen-werkbank',
                'tag' => 'Natur & Handwerk',
                'color' => CategoryColor::Sage,
                'icon' => CategoryIcon::Garden,
                'description' => 'Blumenpflege auf dem Balkon, Gemüsebeet, Obstbaumschnitt, Nistkästen bauen und praktische Tipps rund um Haus und Hof.',
            ],
            [
                'sort_order' => 4,
                'name' => 'Rezeptbüchlein & Küchenduft',
                'slug' => 'rezeptbuechlein-kuechenduft',
                'tag' => 'Kochen & Backen',
                'color' => CategoryColor::Amber,
                'icon' => CategoryIcon::Pot,
                'description' => 'Omas beste Sonntagskuchen, klassische Hausmannskost, Einkochen wie früher, Marmeladen und gute Gerichte für jeden Tag.',
            ],
            [
                'sort_order' => 5,
                'name' => 'Nachbarschaftsrat & Kleine Hilfestunde',
                'slug' => 'nachbarschaftsrat-hilfestunde',
                'tag' => 'Rat & Tat',
                'color' => CategoryColor::Navy,
                'icon' => CategoryIcon::Lamp,
                'description' => 'Geduldige Hilfe von Mensch zu Mensch: Fragen zu Handy, Tablet, Fernseher, Formularen oder Haushalt ganz ohne Fachchinesisch.',
            ],
            [
                'sort_order' => 6,
                'name' => 'Lesesessel & Rätselstündchen',
                'slug' => 'lesesessel-raetselstuendchen',
                'tag' => 'Bücher & Denksport',
                'color' => CategoryColor::Plum,
                'icon' => CategoryIcon::Book,
                'description' => 'Gute Bücher, schöne Gedichte, spannende Hörspiele sowie gemeinsame Wortspiele, Sprichwörter-Raten und knifflige Kopfnüsse.',
            ],
            [
                'sort_order' => 7,
                'name' => 'Melodien für die Seele & Musiktruhe',
                'slug' => 'melodien-musiktruhe',
                'tag' => 'Musik & Kultur',
                'color' => CategoryColor::Terracotta,
                'icon' => CategoryIcon::Radio,
                'description' => 'Lieblingslieder aus alten Zeiten, Klassik, Volksmusik, Chorgesang, Schallplatten-Schätze und schöne Radio- oder Fernsehabende.',
            ],
            [
                'sort_order' => 8,
                'name' => 'Tierische Weggefährten (Pfötchen & Gefieder)',
                'slug' => 'tierische-weggefaehrten',
                'tag' => 'Tierfreunde',
                'color' => CategoryColor::Sage,
                'icon' => CategoryIcon::Paw,
                'description' => 'Freude an Hund, Katze und Wellensittich sowie das Beobachten von Rotkehlchen, Meisen, Eichhörnchen und Igeln am Futterhäuschen.',
            ],
            [
                'sort_order' => 9,
                'name' => 'Spazierwege, Natur & Schöne Fleckchen',
                'slug' => 'spazierwege-natur',
                'tag' => 'Ausflüge & Natur',
                'color' => CategoryColor::Teal,
                'icon' => CategoryIcon::Bench,
                'description' => 'Schöne Ausflugsziele mit Ruhebänken, barrierearme Spazierwege, Kurparks, botanische Gärten und Reiseerinnerungen aus Nah und Fern.',
            ],
            [
                'sort_order' => 10,
                'name' => 'Wohlbefinden & Alte Hausmittelchen',
                'slug' => 'wohlbefinden-hausmittelchen',
                'tag' => 'Körper & Seele',
                'color' => CategoryColor::Sage,
                'icon' => CategoryIcon::Teapot,
                'description' => 'Was gut tut: Kräutertees aus dem Garten, Omas bewährte Hausmittel, sanfte Bewegung im Alltag und erholsamer Schlaf.',
            ],
            [
                'sort_order' => 11,
                'name' => 'Handarbeit, Bastelstube & Sammlerglück',
                'slug' => 'handarbeit-bastelstube',
                'tag' => 'Herz & Hand',
                'color' => CategoryColor::Plum,
                'icon' => CategoryIcon::Yarn,
                'description' => 'Stricken, Häkeln, Nähen, Holzschnitzen, Aquarellmalen, Modelleisenbahn, Briefmarken oder Postkarten alles Selbstgemachte.',
            ],
            [
                'sort_order' => 12,
                'name' => 'Weltgeschehen & Politik am Runden Tisch',
                'slug' => 'weltgeschehen-politik',
                'tag' => 'Sachlicher Dialog',
                'color' => CategoryColor::Navy,
                'icon' => CategoryIcon::Dialogue,
                'description' => 'Respektvoller, ruhiger Austausch über aktuelle Nachrichten, Gesellschaft, Renten- und Kommunalthemen auf Augenhöhe wie unter guten Nachbarn.',
            ],
        ];

        foreach ($tables as $table) {
            Category::query()->updateOrCreate(
                ['slug' => $table['slug']],
                $table
            );
        }
    }
}
