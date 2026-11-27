<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoForumSeeder extends Seeder
{
    /**
     * Seed synthetic members, topics (>= 5 per table), replies (>= 3 per topic),
     * and varied appreciation votes (upvotes & downvotes).
     */
    public function run(): void
    {
        $members = $this->seedSyntheticMembers();
        $voterPool = array_values($members);

        $this->seedSignatureRecipeThread($members);

        $tableTopics = $this->tableTopicBlueprints();

        foreach ($tableTopics as $categorySlug => $entries) {
            $category = Category::query()->where('slug', $categorySlug)->first();
            if ($category === null) {
                continue;
            }

            foreach ($entries as $index => $entry) {
                $author = $members[$entry['author']] ?? $members['martha'];
                $slug = Str::slug($entry['title']).'-'.Str::lower(substr(md5($categorySlug.$index), 0, 5));

                $topic = Topic::query()->firstOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'user_id' => $author->id,
                        'title' => $entry['title'],
                        'body' => $entry['body'],
                        'is_pinned' => $entry['pinned'] ?? false,
                        'is_locked' => $entry['locked'] ?? false,
                        'score' => $entry['score'],
                        'created_at' => now()->subDays($entry['days_ago'] ?? ($index + 1))->subHours($index * 3),
                        'last_activity_at' => now()->subMinutes($entry['minutes_ago'] ?? (($index + 1) * 28)),
                    ]
                );

                if ($topic->posts()->count() === 0) {
                    $this->seedRepliesWithVotes($topic, $voterPool, $index);
                }
            }
        }
    }

    /**
     * Create synthetic PlauderStübchen members without any real personal data.
     *
     * @return array<string, User>
     */
    private function seedSyntheticMembers(): array
    {
        $definitions = [
            'heinrich' => ['HeinrichAdmin', 'heinrich.admin@beispiel.test', UserRole::Admin],
            'brigitte' => ['BrigitteS', 'brigitte.mod@beispiel.test', UserRole::Moderator],
            'karl' => ['BäckermeisterKarl', 'karl.baecker@beispiel.test', UserRole::User],
            'martha' => ['MarthaK', 'martha.k@beispiel.test', UserRole::User],
            'hans' => ['GartenfreundHans', 'hans.garten@beispiel.test', UserRole::User],
            'hilde' => ['OmaHilde', 'hilde.kueche@beispiel.test', UserRole::User],
            'herbert' => ['SuppenkochHerbert', 'herbert.suppe@beispiel.test', UserRole::User],
            'otto' => ['RätselfreundOtto', 'otto.raetsel@beispiel.test', UserRole::User],
            'klara' => ['KlaraS', 'klara.musik@beispiel.test', UserRole::User],
            'waltraud' => ['WaltraudB', 'waltraud.tier@beispiel.test', UserRole::User],
            'paul' => ['WanderfreundPaul', 'paul.natur@beispiel.test', UserRole::User],
            'ingrid' => ['IngridL', 'ingrid.handarbeit@beispiel.test', UserRole::User],
            'werner' => ['WernerK', 'werner.politik@beispiel.test', UserRole::User],
        ];

        $users = [];
        $password = Hash::make('ApfelkuchenMitSahne');

        foreach ($definitions as $key => [$name, $email, $role]) {
            $users[$key] = User::query()->firstOrCreate(
                ['name' => $name],
                [
                    'email' => $email,
                    'password' => $password,
                    'role' => $role,
                    'email_verified_at' => now(),
                ]
            );
        }

        return $users;
    }

    /**
     * Seed the flagship thread at Tisch #4 including moderator & DSGVO-anonymized replies.
     *
     * @param  array<string, User>  $members
     */
    private function seedSignatureRecipeThread(array $members): void
    {
        $rezeptTisch = Category::query()->where('slug', 'rezeptbuechlein-kuechenduft')->first();
        if ($rezeptTisch === null) {
            return;
        }

        $apfelkuchen = Topic::query()->firstOrCreate(
            ['slug' => 'omas-gedeckter-apfelkuchen-vom-blech'],
            [
                'category_id' => $rezeptTisch->id,
                'user_id' => $members['karl']->id,
                'title' => 'Omas gedeckter Apfelkuchen vom Blech (Originalrezept von 1964)',
                'body' => "Guten Tag zusammen in die Runde! Da am Wochenende Besuch vor der Tür steht, habe ich heute das alte handgeschriebene Backbuch meiner Großmutter aus dem Jahr 1964 hervorgeholt.\n\nIhr Geheimnis für einen besonders mürben Teig waren immer zwei Esslöffel saure Sahne zusätzlich zur kalten Butter. Für die Füllung nehme ich leicht säuerliche Boskop-Äpfel mit Zimt. Wer bäckt ihn auch noch nach dieser Art?",
                'is_pinned' => true,
                'is_locked' => false,
                'score' => 18,
                'created_at' => now()->subDay(),
                'last_activity_at' => now()->subMinutes(15),
            ]
        );

        if ($apfelkuchen->posts()->count() === 0) {
            $voters = array_values($members);

            $p1 = Post::query()->create([
                'topic_id' => $apfelkuchen->id,
                'user_id' => $members['brigitte']->id,
                'body' => 'Lieber Karl, was für ein wunderbares Familienrezept! Ich habe diesen Plausch direkt als Herzensplausch oben auf unserem Rezepttisch festgehalten, damit ihn jeder sofort findet.',
                'created_at' => now()->subHours(5),
            ]);
            $this->attachVotes($p1, $voters, upvotes: 9, downvotes: 0);

            $p2 = Post::query()->create([
                'topic_id' => $apfelkuchen->id,
                'user_id' => null,
                'body' => 'Genauso hat meine Mutter den Teig auch immer geknetet! Statt Rosinen hat sie manchmal gehackte Walnüsse unter die Äpfel gehoben.',
                'created_at' => now()->subHours(3),
            ]);
            $this->attachVotes($p2, $voters, upvotes: 6, downvotes: 1);

            $p3 = Post::query()->create([
                'topic_id' => $apfelkuchen->id,
                'user_id' => $members['martha']->id,
                'body' => 'Vielen Dank für das Teilen, lieber Karl! Ich habe noch Boskop-Äpfel im Keller und werde den Trick mit der sauren Sahne morgen Nachmittag direkt ausprobieren.',
                'created_at' => now()->subMinutes(35),
            ]);
            $this->attachVotes($p3, $voters, upvotes: 4, downvotes: 0);

            $p4 = Post::query()->create([
                'topic_id' => $apfelkuchen->id,
                'user_id' => $members['hilde']->id,
                'body' => 'Ich gebe immer noch etwas Zitronenabrieb an die Äpfel, dann schmeckt der Kuchen am zweiten Tag fast noch besser.',
                'created_at' => now()->subMinutes(18),
            ]);
            $this->attachVotes($p4, $voters, upvotes: 3, downvotes: 2);
        }
    }

    /**
     * Create 3-4 varied synthetic replies with distinct upvote/downvote counts for a topic.
     *
     * @param  array<int, User>  $voters
     */
    private function seedRepliesWithVotes(Topic $topic, array $voters, int $seedOffset): void
    {
        $replyTemplates = [
            'Vielen Dank für den schönen Anstoß! Genauso kenne ich das auch noch aus unserer Familie und finde es herrlich, sich darüber auszutauschen.',
            'Da stimme ich dir von Herzen zu. Bei uns hat sich über die Jahre zwar manches leicht verändert, aber der Grundgedanke bleibt derselbe.',
            'Eine Kleinigkeit mache ich manchmal etwas anders: Ich nehme mir dafür gern etwas mehr Ruhe am Vormittag, dann klappt es am besten.',
            'Schön, dass dieses Thema hier am Tisch liegt – ich lese immer wieder gerne mit, welche Erfahrungen ihr damit gemacht habt.',
        ];

        $votePatterns = [
            [7, 0],
            [5, 2],
            [2, 3],
            [8, 1],
            [4, 0],
            [1, 2],
        ];

        $replyCount = 3 + ($seedOffset % 2);
        for ($i = 0; $i < $replyCount; $i++) {
            $author = $voters[($seedOffset + $i + 1) % count($voters)];
            $post = Post::query()->create([
                'topic_id' => $topic->id,
                'user_id' => $author->id,
                'body' => $replyTemplates[($seedOffset + $i) % count($replyTemplates)],
                'created_at' => $topic->created_at->copy()->addMinutes(($i + 1) * 35),
            ]);

            [$up, $down] = $votePatterns[($seedOffset + $i) % count($votePatterns)];
            $this->attachVotes($post, $voters, upvotes: $up, downvotes: $down);
        }
    }

    /**
     * Persist PostVote records and synchronize cached score/helpful_count columns.
     *
     * @param  array<int, User>  $voters
     */
    private function attachVotes(Post $post, array $voters, int $upvotes, int $downvotes): void
    {
        $pool = collect($voters)->shuffle();
        $upVoters = $pool->take($upvotes);
        $downVoters = $pool->slice($upvotes, $downvotes);

        foreach ($upVoters as $voter) {
            PostVote::query()->create([
                'post_id' => $post->id,
                'user_id' => $voter->id,
                'value' => 1,
            ]);
        }

        foreach ($downVoters as $voter) {
            PostVote::query()->create([
                'post_id' => $post->id,
                'user_id' => $voter->id,
                'value' => -1,
            ]);
        }

        $post->update([
            'score' => $upVoters->count() - $downVoters->count(),
            'helpful_count' => $upVoters->count(),
        ]);
    }

    /**
     * Return at least 5 topics per Plaudertisch (covering Aktuelle, Herzenspläusche, Erinnerungsalbum).
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function tableTopicBlueprints(): array
    {
        return [
            'plauderecke-alltagsplaeuschchen' => [
                ['title' => 'Was gab es heute Schönes bei euch zum Sonntagskaffee?', 'body' => 'Bei uns duftet es gerade nach frisch gemahlenem Kaffee und Streuselkuchen. Erzählt doch mal, wie euer Nachmittag aussieht.', 'author' => 'martha', 'score' => 14, 'minutes_ago' => 12],
                ['title' => 'Welche kleinen Freuden haben euch diese Woche ein Lächeln geschenkt?', 'body' => 'Manchmal ist es nur ein freundliches Wort beim Bäcker oder der erste Sonnenstrahl auf der Fensterbank.', 'author' => 'hans', 'score' => 9, 'minutes_ago' => 45],
                ['title' => 'Wie verbringt ihr einen verregneten Nachmittag am liebsten?', 'body' => 'Mit einer guten Tasse Tee, einem Kreuzworträtsel oder doch beim Stöbern in alten Fotoalben?', 'author' => 'hilde', 'score' => 6, 'minutes_ago' => 110],
                ['title' => 'Unser gemütlicher Morgen-Gruß: Wie startet ihr in den Tag?', 'body' => 'Ich beginne den Tag am liebsten ganz ohne Eile mit Nachrichten im Radio und einem warmen Brötchen.', 'author' => 'brigitte', 'score' => 17, 'pinned' => true, 'minutes_ago' => 240],
                ['title' => 'Willkommen in unserer offenen Plauderecke – hier darf jeder mitreden', 'body' => 'Ein herzliches Hallo an alle neuen Gäste und bekannten Gesichter im Stübchen!', 'author' => 'karl', 'score' => 21, 'pinned' => true, 'minutes_ago' => 420],
                ['title' => 'Unsere schönsten Frühlingsgrüße aus dem letzten Jahr', 'body' => 'Diese Sammlung voller netter Grüße heben wir hier im Erinnerungsalbum auf.', 'author' => 'martha', 'score' => 11, 'locked' => true, 'days_ago' => 60],
            ],
            'schatzkaestchen-der-erinnerungen' => [
                ['title' => 'Wer erinnert sich noch an den Milchmann mit der Blechkanne?', 'body' => 'Früh um sechs klapperten bei uns in der Straße die Milchkannen. Wie war das bei euch in der Kindheit?', 'author' => 'karl', 'score' => 16, 'minutes_ago' => 28],
                ['title' => 'Euer erstes eigenes Radio oder der erste Fernseher im Wohnzimmer', 'body' => 'Ich weiß noch genau, wie die ganze Nachbarschaft zum ersten großen Abendprogramm bei uns saß.', 'author' => 'werner', 'score' => 11, 'minutes_ago' => 90],
                ['title' => 'Wie sah euer Schulweg damals aus – zu Fuß, mit dem Rad oder dem Bus?', 'body' => 'Bei uns ging es vier Kilometer über Feldwege, bei Wind und Wetter mit dem Ranzen auf dem Rücken.', 'author' => 'hilde', 'score' => 8, 'minutes_ago' => 190],
                ['title' => 'Alte Berufe und Handwerke aus unserer Jugend', 'body' => 'Scherenschleifer, Dorfschmied oder Tante-Emma-Laden: Welche Erinnerungen verbindet ihr damit?', 'author' => 'brigitte', 'score' => 19, 'pinned' => true, 'minutes_ago' => 300],
                ['title' => 'Sommerferien bei Oma auf dem Land – unvergessene Kindheitstage', 'body' => 'Heuernte, barfuß über die Wiese laufen und abends frische Buttermilch mit Pellkartoffeln.', 'author' => 'otto', 'score' => 15, 'locked' => true, 'days_ago' => 45],
            ],
            'haeuschen-gaertchen-werkbank' => [
                ['title' => 'Wann schneidet ihr eure Rosen im Frühjahr zurück?', 'body' => 'Wartet ihr auf die Forsythienblüte oder legt ihr schon im März mit der Gartenschere los?', 'author' => 'hans', 'score' => 12, 'minutes_ago' => 45],
                ['title' => 'Tomaten auf dem Balkon vorziehen: Welche Sorten tragen zuverlässig?', 'body' => 'Ich suche robuste Cocktailtomaten für einen sonnigen Südbalkon im Kübel.', 'author' => 'martha', 'score' => 9, 'minutes_ago' => 85],
                ['title' => 'Nistkästen im Herbst reinigen – worauf achtet ihr in der Werkbank?', 'body' => 'Ich baue gerade zwei neue Meisenkästen aus unbehandeltem Lärchenholz.', 'author' => 'werner', 'score' => 7, 'minutes_ago' => 210],
                ['title' => 'Stumpfe Gartenscheren und Messer richtig schärfen – einfache Tipps', 'body' => 'Mit einem guten Wetzstein und ein wenig Öl halten alte Werkzeuge Jahrzehnte.', 'author' => 'karl', 'score' => 18, 'pinned' => true, 'minutes_ago' => 330],
                ['title' => 'Unsere Ernte-Bilanz vom letzten Sommer: Tomaten, Bohnen und Kürbis', 'body' => 'Ein schöner Rückblick auf das vergangene Gartenjahr zum Schmökern.', 'author' => 'hans', 'score' => 13, 'locked' => true, 'days_ago' => 70],
            ],
            'rezeptbuechlein-kuechenduft' => [
                ['title' => 'Welche Kartoffelsorte nehmt ihr für einen klassischen Sonntagssalat?', 'body' => 'Nehmt ihr lieber Sieglinde oder Linda – und gehört bei euch warme Fleischbrühe oder Gewürzgurkenwasser an den Salat?', 'author' => 'hans', 'score' => 9, 'minutes_ago' => 25],
                ['title' => 'Schnelles Mittagessen für zwei Personen – was kocht ihr unter der Woche gern?', 'body' => 'Suche einfache Gerichte mit wenig Abwasch, die trotzdem richtig gut schmecken.', 'author' => 'hilde', 'score' => 6, 'minutes_ago' => 120],
                ['title' => 'Bleibt bei euch der Hefeteig im Winter auch manchmal sitzen?', 'body' => 'Stellt ihr die Schüssel auf die warme Heizung oder lieber ins leicht erwärmte Backrohr?', 'author' => 'karl', 'score' => 4, 'minutes_ago' => 300],
                ['title' => 'Große Sammlung: Bewährte Einkoch- und Marmeladen-Tricks ohne viel Zucker', 'body' => 'Wie Erdbeeren, Zwetschgen und Johannisbeeren im Glas schön fruchtig bleiben und nicht anbrennen.', 'author' => 'martha', 'score' => 15, 'pinned' => true, 'minutes_ago' => 480],
                ['title' => 'Sonntagsbraten wie früher: Die besten Tipps für eine kräftige, dunkle Soße', 'body' => 'Wurzelgemüse richtig anrösten, Tomatenmark kurz mitbraten und ganz ohne Tütchen abrunden.', 'author' => 'herbert', 'score' => 12, 'pinned' => true, 'minutes_ago' => 620],
                ['title' => 'Omas Vanillekipferl-Geheimnis: Puderzucker noch warm darüber?', 'body' => 'Wann wendet ihr die Kipferl in Vanillezucker – sofort nach dem Blech oder erst nach kurzem Abkühlen?', 'author' => 'martha', 'score' => 11, 'locked' => true, 'days_ago' => 55],
            ],
            'nachbarschaftsrat-hilfestunde' => [
                ['title' => 'So vergrößerst du die Schrift auf jedem Tablet in 3 Schritten', 'body' => 'Eine ruhige Schritt-für-Schritt-Erklärung ganz ohne englische Fachwörter.', 'author' => 'brigitte', 'score' => 20, 'pinned' => true, 'minutes_ago' => 60],
                ['title' => 'Vorsicht vor seltsamen Anrufen – wie erkennt man falsche Gewinnversprechen?', 'body' => 'Wir sammeln hier ruhige Tipps, wie man sich am Telefon höflich und sicher schützt.', 'author' => 'werner', 'score' => 16, 'pinned' => true, 'minutes_ago' => 140],
                ['title' => 'Fernseher stellt plötzlich die Untertitel an – wo schaltet man das ab?', 'body' => 'Seit gestern erscheinen bei mir weiße Texte unten im Bild, wie finde ich die passende Taste?', 'author' => 'hilde', 'score' => 7, 'minutes_ago' => 180],
                ['title' => 'Batterien für Hörgeräte und Fernbedienungen richtig aufbewahren', 'body' => 'Lieber bei Zimmertemperatur im Schrank als im Kühlschrank lagern.', 'author' => 'paul', 'score' => 5, 'minutes_ago' => 290],
                ['title' => 'Alte Briefe und Rechnungen sortieren: Wie lange hebt ihr Unterlagen auf?', 'body' => 'Was darf nach ein paar Jahren ins Altpapier und was gehört sicher in den Ordner?', 'author' => 'otto', 'score' => 8, 'locked' => true, 'days_ago' => 40],
            ],
            'lesesessel-raetselstuendchen' => [
                ['title' => 'Unser Dienstags-Rätsel: Welches alte Sprichwort suchen wir?', 'body' => 'Erster Tipp: Es hat etwas mit einem frühen Vogel und dem Handwerk zu tun. Wer löst es zuerst?', 'author' => 'otto', 'score' => 14, 'minutes_ago' => 32],
                ['title' => 'Welche Romane oder Heimatgeschichten haben euch zuletzt gefesselt?', 'body' => 'Ich suche einen schönen Schmöker in großer Schrift für ruhige Abende auf dem Sofa.', 'author' => 'klara', 'score' => 10, 'minutes_ago' => 95],
                ['title' => 'Kreuzworträtsel-Hilfe: Fluss in Norddeutschland mit 4 Buchstaben?', 'body' => 'Mir fehlt nur noch ein Wort ganz unten rechts in der Sonntagszeitung.', 'author' => 'hilde', 'score' => 5, 'minutes_ago' => 170],
                ['title' => 'Schöne Gedichte zum Auswendiglernen und Weitergeben', 'body' => 'Von Theodor Fontane bis Joseph von Eichendorff – teilt gerne eure liebsten Verse.', 'author' => 'brigitte', 'score' => 17, 'pinned' => true, 'minutes_ago' => 360],
                ['title' => 'Große Winter-Wörterkette 2025 – zum Nachlesen im Album', 'body' => 'Über 80 zusammengesetzte Wörter rund um Winter, Schnee und Kaminfeuer!', 'author' => 'otto', 'score' => 12, 'locked' => true, 'days_ago' => 50],
            ],
            'melodien-musiktruhe' => [
                ['title' => 'Welche Schallplatte habt ihr euch damals als erste gekauft?', 'body' => 'Bei mir war es eine kleine Single vom ersten eigenen Lehrlingsgeld – ein unvergesslicher Moment.', 'author' => 'klara', 'score' => 13, 'minutes_ago' => 40],
                ['title' => 'Sonntagsmelodien im Radio: Welche Sendungen hört ihr noch gerne?', 'body' => 'Zwischen Klassik, Operette und alten Schlagern gibt es am Sonntagvormittag noch echte Perlen.', 'author' => 'otto', 'score' => 8, 'minutes_ago' => 130],
                ['title' => 'Gemeinsames Singen im Chor oder zu Hause – welche Lieder gehören dazu?', 'body' => 'Ob Volkslieder im Frühling oder Abendlieder im Advent, Singen tut der Seele gut.', 'author' => 'martha', 'score' => 11, 'minutes_ago' => 220],
                ['title' => 'Unvergessene Konzertabende und Theaterbesuche aus früheren Jahren', 'body' => 'Erzählt von euren schönsten Erinnerungen im Opernhaus oder im kleinen Dorfsaal.', 'author' => 'klara', 'score' => 16, 'pinned' => true, 'minutes_ago' => 390],
                ['title' => 'Unsere schönsten Advents- und Weihnachtslieder aus dem letzten Jahr', 'body' => 'Gesammelte Liedtitel und Erinnerungen für ruhige Stunden.', 'author' => 'brigitte', 'score' => 14, 'locked' => true, 'days_ago' => 80],
            ],
            'tierische-weggefaehrten' => [
                ['title' => 'Das Rotkehlchen auf meiner Terrasse kommt jetzt jeden Morgen', 'body' => 'Es pickt ganz zutraulich die Haferflocken direkt neben der Balkontür auf.', 'author' => 'martha', 'score' => 15, 'minutes_ago' => 22],
                ['title' => 'Welches Vogelfutter mögen Meisen und Spatzen bei euch am liebsten?', 'body' => 'Bei mir sind geschälte Sonnenblumenkerne und selbstgemachte Meisenknödel sofort weg.', 'author' => 'waltraud', 'score' => 10, 'minutes_ago' => 75],
                ['title' => 'Unser alter Dackel Bruno liebt seine gemütlichen Nachmittagsrunden', 'body' => 'Mit zwölf Jahren geht alles etwas ruhiger, aber neugierig schnüffeln muss immer sein.', 'author' => 'paul', 'score' => 12, 'minutes_ago' => 160],
                ['title' => 'Igel im Garten sicher überwintern lassen – kleine Checkliste', 'body' => 'Ein Laubhaufen in einer ruhigen Gartenecke hilft unseren stacheligen Nachbarn enorm.', 'author' => 'hans', 'score' => 18, 'pinned' => true, 'minutes_ago' => 310],
                ['title' => 'Geschichten von treuen Katzen und Wellensittichen aus der Nachbarschaft', 'body' => 'Abgeschlossene Sammelrunde zum Schmökern für alle Tierfreunde.', 'author' => 'waltraud', 'score' => 9, 'locked' => true, 'days_ago' => 35],
            ],
            'spazierwege-natur' => [
                ['title' => 'Die schönsten Uferwege mit sonnigen Bänken im Frühling', 'body' => 'Ich liebe Strecken, auf denen alle paar hundert Meter eine gemütliche Bank zum Durchschnaufen steht.', 'author' => 'paul', 'score' => 11, 'minutes_ago' => 50],
                ['title' => 'Botanische Gärten und Kurparks als ruhige Ausflugsziele', 'body' => 'Flache Wege, Schatten unter alten Bäumen und oft ein nettes Café direkt am Eingang.', 'author' => 'hans', 'score' => 9, 'minutes_ago' => 140],
                ['title' => 'Welche Frühblüher habt ihr diese Woche schon entdeckt?', 'body' => 'Unter unserer alten Buche leuchten jetzt schon ganze Teppiche aus Schneeglöckchen.', 'author' => 'martha', 'score' => 7, 'minutes_ago' => 230],
                ['title' => 'Tipps für bequeme Wanderschuhe und leichte Gehstöcke', 'body' => 'Worauf achtet ihr beim Kauf, damit die Füße auch nach einer Stunde noch frisch sind?', 'author' => 'paul', 'score' => 14, 'pinned' => true, 'minutes_ago' => 380],
                ['title' => 'Goldene Oktober-Spaziergänge – unsere Eindrücke vom letzten Herbst', 'body' => 'Gesammelte Naturbeobachtungen im Erinnerungsalbum.', 'author' => 'werner', 'score' => 10, 'locked' => true, 'days_ago' => 65],
            ],
            'wohlbefinden-hausmittelchen' => [
                ['title' => 'Frischer Salbeitee mit Honig – was hilft euch bei rauem Hals?', 'body' => 'Bei den ersten kalten Tagen setze ich mir abends immer gleich eine Kanne Salbeitee auf.', 'author' => 'hilde', 'score' => 13, 'minutes_ago' => 35],
                ['title' => 'Kamille, Melisse oder Pfefferminze: Eure liebsten Kräutertees aus dem Garten', 'body' => 'Selbst getrocknete Blätter schmecken einfach viel milder und runder als Teebeutel.', 'author' => 'martha', 'score' => 10, 'minutes_ago' => 115],
                ['title' => 'Sanfte Dehnübungen am Morgen auf dem Stuhl – macht ihr das auch?', 'body' => 'Fünf Minuten Schulterkreisen nach dem Aufstehen lockern den Rücken wunderbar auf.', 'author' => 'brigitte', 'score' => 8, 'minutes_ago' => 205],
                ['title' => 'Tipps für einen ruhigen, erholsamen Schlaf ohne schweres Grübeln', 'body' => 'Abends kein aufregendes Fernsehen mehr, sondern ein paar ruhige Seiten im Buch lesen.', 'author' => 'klara', 'score' => 16, 'pinned' => true, 'minutes_ago' => 410],
                ['title' => 'Omas bewährte Hausmittel für Haushalt und Wohlbefinden', 'body' => 'Von Lavendelsäckchen im Kleiderschrank bis zum warmen Kirschkernkissen.', 'author' => 'hilde', 'score' => 12, 'locked' => true, 'days_ago' => 50],
            ],
            'handarbeit-bastelstube' => [
                ['title' => 'Warme Wollsocken stricken: Welche Fersen-Technik nutzt ihr?', 'body' => 'Strickt ihr lieber die klassische Käppchenferse oder die Bumerangferse?', 'author' => 'ingrid', 'score' => 12, 'minutes_ago' => 42],
                ['title' => 'Alte Holzfiguren restaurieren und liebevoll neu bemalen', 'body' => 'Auf dem Dachboden habe ich einen kleinen Nussknacker gefunden, der neue Farbe braucht.', 'author' => 'karl', 'score' => 7, 'minutes_ago' => 150],
                ['title' => 'Briefmarken- und Postkarten-Alben sortieren: Wer sammelt hier noch?', 'body' => 'Besonders alte Ansichtskarten aus den 1950er Jahren erzählen ganze Geschichten.', 'author' => 'otto', 'score' => 9, 'minutes_ago' => 250],
                ['title' => 'Gehäkelte Topflappen und Tischdeckchen – zeitlose Klassiker für die Küche', 'body' => 'Aus dicker Baumwolle gehäkelt halten sie ewig und sind tolle kleine Geschenke.', 'author' => 'ingrid', 'score' => 15, 'pinned' => true, 'minutes_ago' => 440],
                ['title' => 'Unsere Weihnachts-Basteleien aus dem vergangenen Winter', 'body' => 'Strohsterne, Fröbelsterne und selbstgezogene Bienenwachskerzen zum Nachlesen.', 'author' => 'martha', 'score' => 11, 'locked' => true, 'days_ago' => 75],
            ],
            'weltgeschehen-politik' => [
                ['title' => 'Bürgerbus und Nahverkehr im Landkreis – wie klappt das bei euch?', 'body' => 'Bei uns fährt seit Herbst zweimal täglich ein kleiner Rufbus bis zum Marktplatz. Wie sind eure Erfahrungen?', 'author' => 'werner', 'score' => 14, 'minutes_ago' => 30],
                ['title' => 'Wochenmärkte und kleine Dorfläden erhalten – was funktioniert vor Ort?', 'body' => 'Ein Treffpunkt im Ort ist so wichtig für alle, die nicht weit fahren möchten.', 'author' => 'brigitte', 'score' => 11, 'minutes_ago' => 105],
                ['title' => 'Sitzbänke und sichere Zebrastreifen in der Gemeinde anregen', 'body' => 'Habt ihr schon einmal über den Seniorenbeirat oder das Rathaus eine Bank aufstellen lassen?', 'author' => 'paul', 'score' => 9, 'minutes_ago' => 215],
                ['title' => 'Gesprächskultur am Runden Tisch: Sachlich, ruhig und respektvoll', 'body' => 'Hier hören wir einander zu und bleiben immer höflich – auch wenn man mal verschiedener Meinung ist.', 'author' => 'werner', 'score' => 19, 'pinned' => true, 'minutes_ago' => 370],
                ['title' => 'Rückblick auf die kommunale Bürgerversammlung im letzten Herbst', 'body' => 'Zusammenfassung der wichtigsten Ergebnisse für unsere Nachbarschaft.', 'author' => 'karl', 'score' => 8, 'locked' => true, 'days_ago' => 42],
            ],
        ];
    }
}
