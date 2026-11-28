<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\Topic;
use App\Models\TopicVote;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoForumSeeder extends Seeder
{
    /**
     * Seed organic, purely synthetic forum data covering all UI/UX edge cases:
     * varied table activity (4–13 topics), table pagination (> 8 active), thread
     * pagination (> 15 replies), empty/singular states (0 & 1 reply, empty album),
     * orthogonal pin+lock threads, DSGVO anonymized authors (topics & posts),
     * positive/neutral/negative scores, and multi-table search pagination.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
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
                    $authorKey = array_key_exists('author', $entry) ? $entry['author'] : 'martha';
                    $authorId = $authorKey === null ? null : ($members[$authorKey] ?? $members['martha'])->id;
                    $slug = Str::slug($entry['title']).'-'.Str::lower(substr(md5($categorySlug.$index), 0, 5));

                    $createdAt = now()
                        ->subDays($entry['days_ago'] ?? ($index + 1))
                        ->subHours(($index * 5) % 19);
                    $lastActivityAt = isset($entry['days_ago'])
                        ? $createdAt->copy()->addHours(6)
                        : now()->subMinutes($entry['minutes_ago'] ?? (($index + 1) * 34));

                    $topic = Topic::query()->firstOrCreate(
                        ['slug' => $slug],
                        [
                            'category_id' => $category->id,
                            'user_id' => $authorId,
                            'title' => $entry['title'],
                            'body' => $entry['body'],
                            'is_pinned' => $entry['pinned'] ?? false,
                            'is_locked' => $entry['locked'] ?? false,
                            'score' => 0,
                            'created_at' => $createdAt,
                            'last_activity_at' => $lastActivityAt,
                        ]
                    );

                    if ($topic->votes()->count() === 0) {
                        $this->attachTopicVotes($topic, $voterPool, (int) ($entry['score'] ?? 0), $index);
                    }

                    $replyCount = $entry['replies'] ?? $this->defaultReplyCount($categorySlug, $index);
                    if ($replyCount > 0 && $topic->posts()->count() === 0) {
                        $this->seedRepliesWithVotes(
                            $topic,
                            $voterPool,
                            $replyCount,
                            crc32($categorySlug.'-'.$index),
                            $entry['include_anonymized_reply'] ?? false
                        );
                    }
                }
            }
        });
    }

    /**
     * Create 19 synthetic PlauderStübchen members without any real personal data.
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
            'helga' => ['HelgaAusBremen', 'helga.nord@beispiel.test', UserRole::User],
            'guenter' => ['WerkbankGünter', 'guenter.werk@beispiel.test', UserRole::User],
            'gertrud' => ['TeefreundinGertrud', 'gertrud.tee@beispiel.test', UserRole::User],
            'dieter' => ['DieterM', 'dieter.m@beispiel.test', UserRole::User],
            'ursula' => ['LeseratteUrsula', 'ursula.buch@beispiel.test', UserRole::User],
            'friedrich' => ['GärtnerFriedrich', 'friedrich.beet@beispiel.test', UserRole::User],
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
     * Seed the flagship thread at Tisch #4 with 17 handcrafted replies (> Post::PER_PAGE)
     * so live demos showcase thread pagination (Seite 1 von 2), moderator & admin badges,
     * DSGVO-anonymized replies, and varied vote balances.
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
                'body' => "Guten Tag zusammen in die Runde! Da am Wochenende Besuch zum Sonntagskaffee vor der Tür steht, habe ich heute das alte handgeschriebene Backbuch meiner Großmutter aus dem Jahr 1964 hervorgeholt.\n\nIhr Geheimnis für einen besonders mürben Teig waren immer zwei Esslöffel saure Sahne zusätzlich zur kalten Butter. Für die Füllung nehme ich leicht säuerliche Boskop-Äpfel mit etwas Zimt und einer Prise gemahlener Vanille. Wer bäckt seinen Apfelkuchen auch noch nach dieser alten Art?",
                'is_pinned' => true,
                'is_locked' => false,
                'score' => 0,
                'created_at' => now()->subDays(2),
                'last_activity_at' => now()->subMinutes(15),
            ]
        );

        // Exclude HeinrichAdmin from pre-cast flagship votes so admin demos can test fresh voting.
        $votersWithoutAdmin = array_values(array_filter(
            $members,
            static fn (User $user): bool => $user->role !== UserRole::Admin
        ));

        if ($apfelkuchen->votes()->count() === 0) {
            $this->attachTopicVotes($apfelkuchen, $votersWithoutAdmin, score: 15, seedOffset: 4);
        }

        if ($apfelkuchen->posts()->count() === 0) {
            $replies = [
                ['author' => 'brigitte', 'hours_ago' => 36, 'up' => 11, 'down' => 0, 'body' => 'Lieber Karl, was für ein wunderbares Familienrezept! Ich habe diesen Plausch direkt als Herzensplausch oben auf unserem Rezepttisch festgehalten, damit ihn jeder sofort findet.'],
                ['author' => null, 'hours_ago' => 33, 'up' => 8, 'down' => 1, 'body' => 'Genauso hat meine Mutter den Teig auch immer geknetet! Statt Rosinen hat sie manchmal gehackte Walnüsse unter die Äpfel gehoben – herrlich zum Nachmittagskaffee.'],
                ['author' => 'martha', 'hours_ago' => 30, 'up' => 6, 'down' => 0, 'body' => 'Vielen Dank für das Teilen, lieber Karl! Ich habe noch Boskop-Äpfel im Keller und werde den Trick mit der sauren Sahne morgen Nachmittag direkt ausprobieren.'],
                ['author' => 'hilde', 'hours_ago' => 27, 'up' => 5, 'down' => 2, 'body' => 'Ich gebe immer noch etwas Zitronenabrieb an die Äpfel, dann schmeckt der Kuchen am zweiten Tag fast noch besser.'],
                ['author' => 'hans', 'hours_ago' => 24, 'up' => 7, 'down' => 0, 'body' => 'Bei uns im Garten tragen die alten Boskop-Bäume dieses Jahr wieder prächtig. Genau für solche Rezepte lagern wir sie den Winter über im kühlen Keller.'],
                ['author' => 'herbert', 'hours_ago' => 22, 'up' => 4, 'down' => 1, 'body' => 'Kleiner Tipp aus meiner Küche: Eine dünne Schicht gemahlene Haselnüsse auf dem unteren Teigboden verhindert zuverlässig, dass der Boden durchweicht.'],
                ['author' => 'helga', 'hours_ago' => 19, 'up' => 5, 'down' => 0, 'body' => 'In Bremen legen wir gern noch einen Hauch Rumrosinen mit hinein, aber für die Enkelkinder lasse ich den Rum natürlich weg und weiche sie in Apfelsaft ein.'],
                ['author' => 'otto', 'hours_ago' => 17, 'up' => 3, 'down' => 0, 'body' => 'Allein vom Lesen duftet es hier schon nach Zimt und warmem Blechkuchen! Ich glaube, ich muss meine Frau am Wochenende ganz lieb bitten.'],
                ['author' => 'gertrud', 'hours_ago' => 15, 'up' => 6, 'down' => 0, 'body' => 'Dazu eine frisch aufgebrühte Kanne Ostfriesentee oder ein guter Filterkaffee – viel gemütlicher kann ein Sonntag gar nicht werden.'],
                ['author' => 'dieter', 'hours_ago' => 13, 'up' => 1, 'down' => 3, 'body' => 'Ich bin ehrlich: Mir persönlich ist gedeckter Apfelkuchen oft zu mächtig, ich greife lieber zu einem lockeren Rührteig mit versunkenen Äpfeln.'],
                ['author' => 'klara', 'hours_ago' => 11, 'up' => 4, 'down' => 0, 'body' => 'Danke für das alte Rezept, Karl! Solche handschriftlichen Backbücher sind echte Familienschätze, die unbedingt weitergegeben werden sollten.'],
                ['author' => 'guenter', 'hours_ago' => 9, 'up' => 3, 'down' => 1, 'body' => 'Wie lange lässt du den Mürbeteig im Kühlschrank ruhen, bevor du ihn ausrollst? Bei mir reißt die obere Decke sonst gern ein wenig ein.'],
                ['author' => 'karl', 'hours_ago' => 7, 'up' => 9, 'down' => 0, 'body' => 'Hallo Günter, eine knappe Stunde im Kühlschrank reicht völlig aus. Am einfachsten rollst du die Teigdecke zwischen zwei Lagen Backpapier aus – dann reißt nichts!'],
                ['author' => 'ingrid', 'hours_ago' => 5, 'up' => 5, 'down' => 0, 'body' => 'Der Trick mit dem Backpapier ist Gold wert! Früher habe ich immer mit dem Nudelholz gekämpft, seitdem klappt es jedes Mal ganz entspannt.'],
                ['author' => 'ursula', 'hours_ago' => 3, 'up' => 4, 'down' => 0, 'body' => 'Ich habe mir das Rezept gerade sauber auf eine Karteikarte abgeschrieben und in mein Küchenbuch geheftet. Herzlichen Dank an alle für die tollen Ergänzungen!'],
                ['author' => 'friedrich', 'hours_ago' => 2, 'up' => 6, 'down' => 0, 'body' => 'Auf Seite zwei melde ich mich auch noch kurz zu Wort: Wer keinen Boskop bekommt, fährt mit Elstar oder Jonagold fast genauso gut – Hauptsache nicht zu mehlig.'],
                ['author' => 'heinrich', 'hours_ago' => 1, 'up' => 8, 'down' => 0, 'body' => 'Was für eine herzliche, lebendige Runde! Genau für solchen Austausch voller Erfahrung und guter Tipps haben wir das PlauderStübchen ins Leben gerufen.'],
            ];

            foreach ($replies as $entry) {
                $authorId = $entry['author'] === null ? null : $members[$entry['author']]->id;
                $post = Post::query()->create([
                    'topic_id' => $apfelkuchen->id,
                    'user_id' => $authorId,
                    'body' => $entry['body'],
                    'created_at' => now()->subHours($entry['hours_ago']),
                ]);

                $this->attachPostVotes($post, $votersWithoutAdmin, upvotes: $entry['up'], downvotes: $entry['down']);
            }
        }
    }

    /**
     * Pick an organic, non-uniform reply count (1–7) when a blueprint does not set one explicitly.
     */
    private function defaultReplyCount(string $categorySlug, int $index): int
    {
        $distribution = [2, 5, 3, 6, 1, 4, 7, 2, 4, 3, 5, 2];

        return $distribution[(abs(crc32($categorySlug)) + $index) % count($distribution)];
    }

    /**
     * Create varied synthetic replies with distinct upvote/downvote counts for a topic.
     *
     * @param  array<int, User>  $voters
     */
    private function seedRepliesWithVotes(
        Topic $topic,
        array $voters,
        int $replyCount,
        int $seedOffset,
        bool $includeAnonymizedReply = false
    ): void {
        $replyTemplates = [
            'Vielen Dank für den schönen Anstoß! Genauso kenne ich das auch noch aus unserer Familie und finde es herrlich, sich in Ruhe darüber auszutauschen.',
            'Da stimme ich dir von Herzen zu. Bei uns hat sich über die Jahre zwar manches leicht verändert, aber der Grundgedanke bleibt derselbe.',
            'Eine Kleinigkeit mache ich manchmal etwas anders: Ich nehme mir dafür gern etwas mehr Zeit am Vormittag, dann klappt es ohne jede Hektik am besten.',
            'Schön, dass dieses Thema hier am Tisch liegt – ich lese immer wieder gerne mit, welche unterschiedlichen Erfahrungen ihr damit gemacht habt.',
            'Das erinnert mich sofort an meine Eltern! Sie haben immer gesagt, mit ein wenig Geduld und guter Vorbereitung gelingt fast alles doppelt so gut.',
            'Danke für den hilfreichen Tipp, das probiere ich nächste Woche auf jeden Fall einmal aus und berichte euch dann hier am Tisch.',
            'Bei uns in der Nachbarschaft wird genau darüber gerade auch oft gesprochen. Tut gut zu merken, dass es anderen ganz ähnlich geht.',
            'Ich habe damit vor einigen Jahren einmal eine kleine Panne erlebt, aber seit ich es etwas ruhiger angehe, funktioniert es wunderbar.',
            'Wunderbar beschrieben – ganz ohne komplizierte Fachwörter. Genau dafür schaue ich so gerne bei einer Tasse Kaffee hier vorbei.',
            'Interessanter Blickwinkel! So hatte ich das bisher noch gar nicht betrachtet, aber da ist wirklich etwas Wahres dran.',
            'Bei uns war das früher ein festes Ritual am Wochenende. Schön, dass wir solche Erinnerungen hier gemeinsam wachhalten können.',
            'Ich gebe da immer noch eine kleine persönliche Note hinzu – jeder hat ja im Lauf der Jahre seine eigenen kleinen Kniffe gesammelt.',
            'Ehrlich gesagt sehe ich das ein bisschen anders, aber genau deshalb ist ein respektvoller Austausch am Tisch ja so bereichernd.',
            'Das habe ich mir direkt notiert! Man lernt eben doch nie aus, selbst wenn man manche Dinge schon seit Jahrzehnten kennt.',
            'Vielen Dank fürs Teilen – das hat mir heute Nachmittag wirklich ein warmes Lächeln ins Gesicht gezaubert.',
            'Falls jemand noch eine einfache Variante für Einsteiger kennt, freue ich mich sehr über weitere Hinweise hier in der Runde.',
            'Genau so mache ich es seit zwanzig Jahren und bin damit immer gut gefahren. Manchmal sind die schlichten Lösungen eben die besten.',
            'Schöne Grüße aus dem Norden in die Runde! Bei uns gehört dazu traditionell noch ein gemütlicher Plausch nach dem Abendbrot.',
        ];

        $votePatterns = [
            [6, 0],
            [4, 1],
            [2, 3],
            [8, 0],
            [3, 0],
            [1, 2],
            [5, 1],
            [0, 0],
            [7, 1],
            [2, 0],
        ];

        $offset = abs($seedOffset);
        $templateCount = count($replyTemplates);
        $voterCount = count($voters);

        for ($i = 0; $i < $replyCount; $i++) {
            $isAnonymized = $includeAnonymizedReply && $i === 1;
            $authorId = $isAnonymized
                ? null
                : $voters[($offset + $i * 3 + 1) % $voterCount]->id;

            $post = Post::query()->create([
                'topic_id' => $topic->id,
                'user_id' => $authorId,
                'body' => $replyTemplates[($offset + $i * 5) % $templateCount],
                'created_at' => $topic->created_at->copy()->addMinutes(($i + 1) * 42),
            ]);

            [$up, $down] = $votePatterns[($offset + $i) % count($votePatterns)];
            $this->attachPostVotes($post, $voters, upvotes: $up, downvotes: $down);
        }
    }

    /**
     * Persist real TopicVote records so `topics.score` matches `SUM(topic_votes.value)`.
     *
     * @param  array<int, User>  $voters
     */
    private function attachTopicVotes(Topic $topic, array $voters, int $score, int $seedOffset): void
    {
        if ($score === 0) {
            $topic->update(['score' => 0]);

            return;
        }

        $voterCount = count($voters);
        $needed = min(abs($score), $voterCount);
        $voteValue = $score > 0 ? 1 : -1;
        $start = abs($seedOffset) % $voterCount;

        for ($i = 0; $i < $needed; $i++) {
            $voter = $voters[($start + $i) % $voterCount];
            TopicVote::query()->create([
                'topic_id' => $topic->id,
                'user_id' => $voter->id,
                'value' => $voteValue,
            ]);
        }

        $topic->update(['score' => $needed * $voteValue]);
    }

    /**
     * Persist PostVote records and synchronize cached score/helpful_count columns.
     *
     * @param  array<int, User>  $voters
     */
    private function attachPostVotes(Post $post, array $voters, int $upvotes, int $downvotes): void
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
     * Return organic topic blueprints across all 12 tables (4–13 topics per table).
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function tableTopicBlueprints(): array
    {
        return [
            // Tisch #1: Belebt (12 Pläusche: 9 aktuell -> Tisch-Pagination, 2 Herzen, 1 Album)
            'plauderecke-alltagsplaeuschchen' => [
                ['title' => 'Was gab es heute Schönes bei euch zum Sonntagskaffee?', 'body' => 'Bei uns duftet es gerade nach frisch gemahlenem Kaffee und warmem Streuselkuchen. Erzählt doch mal, wie euer Nachmittag aussieht.', 'author' => 'martha', 'score' => 12, 'minutes_ago' => 12, 'replies' => 6, 'include_anonymized_reply' => true],
                ['title' => 'Welche kleinen Freuden haben euch diese Woche ein Lächeln geschenkt?', 'body' => 'Manchmal ist es nur ein freundliches Wort beim Bäcker, ein netter Brief oder der erste Sonnenstrahl auf der Fensterbank.', 'author' => 'hans', 'score' => 8, 'minutes_ago' => 38, 'replies' => 4],
                ['title' => 'Wie verbringt ihr einen verregneten Nachmittag am liebsten?', 'body' => 'Mit einer guten Tasse Kaffee oder Tee, einem Kreuzworträtsel oder doch beim Stöbern in alten Fotoalben?', 'author' => 'hilde', 'score' => 6, 'minutes_ago' => 95, 'replies' => 5],
                ['title' => 'Brandneu in der Runde: Wo trinkt ihr euren Morgenkaffee am liebsten?', 'body' => 'Am Küchentisch mit Blick in den Garten oder gemütlich im Sessel mit der Tageszeitung? Ich bin gespannt auf eure ersten Antworten!', 'author' => 'helga', 'score' => 0, 'minutes_ago' => 18, 'replies' => 0],
                ['title' => 'Wochenmarkt am Samstag: Was landet bei euch immer im Korb?', 'body' => 'Bei mir sind es frische Eier vom Bauernstand, ein kleines Bund Blumen und meistens noch ein warmes Stück Kuchen für später.', 'author' => 'gertrud', 'score' => 7, 'minutes_ago' => 145, 'replies' => 3],
                ['title' => 'Geht ihr lieber früh morgens einkaufen oder erst nach dem Mittag?', 'body' => 'Am frühen Vormittag ist es oft schön ruhig, aber nachmittags trifft man manchmal mehr bekannte Gesichter zum kurzen Schwatz.', 'author' => 'dieter', 'score' => 3, 'minutes_ago' => 210, 'replies' => 2],
                ['title' => 'Telefonieren oder doch lieber noch eine handgeschriebene Postkarte?', 'body' => 'Ich freue mich über jeden Anruf, aber eine echte Postkarte im Briefkasten hat doch etwas ganz Besonderes.', 'author' => 'ursula', 'score' => 10, 'minutes_ago' => 260, 'replies' => 5],
                ['title' => 'Wie haltet ihr Ordnung bei all den Geburtstagen in der Familie?', 'body' => 'Habt ihr noch den guten alten Wandkalender in der Küche hängen, in den jedes Jahr alles sauber übertragen wird?', 'author' => 'klara', 'score' => 5, 'minutes_ago' => 340, 'replies' => 1],
                ['title' => 'Werbung im Briefkasten jeden Tag – nervt euch das auch manchmal?', 'body' => 'Trotz kleinem Aufkleber landet bei mir jede Woche ein ganzer Stapel bunter Zettel im Kasten. Wie geht ihr damit um?', 'author' => 'guenter', 'score' => -1, 'minutes_ago' => 430, 'replies' => 3],
                ['title' => 'Unser gemütlicher Morgen-Gruß: Wie startet ihr in den Tag?', 'body' => 'Ich beginne den Tag am liebsten ganz ohne Eile mit Nachrichten im Radio, einem warmen Brötchen und einer Tasse Kaffee.', 'author' => 'brigitte', 'score' => 14, 'pinned' => true, 'minutes_ago' => 240, 'replies' => 7],
                ['title' => 'Willkommen in unserer offenen Plauderecke – hier darf jeder mitreden', 'body' => 'Ein herzliches Hallo an alle neuen Gäste und bekannten Gesichter im PlauderStübchen! Schaut euch in Ruhe um und setzt euch einfach dazu.', 'author' => 'karl', 'score' => 16, 'pinned' => true, 'minutes_ago' => 420, 'replies' => 6],
                ['title' => 'Unsere schönsten Frühlingsgrüße aus dem letzten Jahr', 'body' => 'Diese Sammlung voller netter Grüße, kleiner Gedichte und Sonnenstrahlen heben wir hier im Erinnerungsalbum auf.', 'author' => 'martha', 'score' => 9, 'locked' => true, 'days_ago' => 60, 'replies' => 4],
            ],

            // Tisch #2: Mittelstark (7 Pläusche inkl. 1 DSGVO-anonymisiertem Topic & 1 archiviertem Herzensplausch!)
            'schatzkaestchen-der-erinnerungen' => [
                ['title' => 'Wer erinnert sich noch an den Milchmann mit der Blechkanne?', 'body' => 'Früh um sechs klapperten bei uns in der Straße die Milchkannen. Wie war das bei euch in der Kindheit?', 'author' => 'karl', 'score' => 13, 'minutes_ago' => 28, 'replies' => 6],
                ['title' => 'Euer erstes eigenes Radio oder der erste Fernseher im Wohnzimmer', 'body' => 'Ich weiß noch genau, wie die ganze Nachbarschaft zum ersten großen Abendprogramm bei uns auf dem Sofa saß.', 'author' => 'werner', 'score' => 9, 'minutes_ago' => 90, 'replies' => 4],
                ['title' => 'Wie sah euer Schulweg damals aus – zu Fuß, mit dem Rad oder dem Bus?', 'body' => 'Bei uns ging es vier Kilometer über Feldwege, bei Wind und Wetter mit dem Ranzen auf dem Rücken.', 'author' => 'hilde', 'score' => 7, 'minutes_ago' => 190, 'replies' => 3],
                ['title' => 'Sonntags-Kaffeetafel mit dem guten Porzellan aus der Vitrine', 'body' => 'Wenn früher Besuch kam, wurde das feine Goldrand-Geschirr hervorgeholt und es gab selbstgebackenen Kuchen. Wer kennt das noch?', 'author' => null, 'score' => 11, 'minutes_ago' => 275, 'replies' => 5],
                ['title' => 'Alte Berufe und Handwerke aus unserer Jugend', 'body' => 'Scherenschleifer, Dorfschmied oder Tante-Emma-Laden: Welche Erinnerungen verbindet ihr damit?', 'author' => 'brigitte', 'score' => 15, 'pinned' => true, 'minutes_ago' => 300, 'replies' => 7, 'include_anonymized_reply' => true],
                ['title' => 'Sommerferien bei Oma auf dem Land – unvergessene Kindheitstage', 'body' => 'Heuernte, barfuß über die Wiese laufen und abends frische Buttermilch mit Pellkartoffeln – diese wunderbare Sammlung bleibt als Herzensplausch im Erinnerungsalbum.', 'author' => 'otto', 'score' => 14, 'pinned' => true, 'locked' => true, 'days_ago' => 45, 'replies' => 6],
                ['title' => 'Unsere schönsten Weihnachtsmarkt-Erinnerungen aus den 1960ern', 'body' => 'Gebrannte Mandeln, dampfende Tassen und echte Kerzen am großen Tannenbaum auf dem Marktplatz.', 'author' => 'helga', 'score' => 8, 'locked' => true, 'days_ago' => 92, 'replies' => 3],
            ],

            // Tisch #3: Mittelstark (8 Pläusche inkl. Singular-Fälle: 1 Kaffeetasse, 1 Wortmeldung)
            'haeuschen-gaertchen-werkbank' => [
                ['title' => 'Wann schneidet ihr eure Rosen im Frühjahr zurück?', 'body' => 'Wartet ihr auf die Forsythienblüte oder legt ihr schon im März mit der Gartenschere los?', 'author' => 'hans', 'score' => 11, 'minutes_ago' => 45, 'replies' => 5],
                ['title' => 'Tomaten auf dem Balkon vorziehen: Welche Sorten tragen zuverlässig?', 'body' => 'Ich suche robuste Cocktailtomaten für einen sonnigen Südbalkon im Kübel.', 'author' => 'martha', 'score' => 8, 'minutes_ago' => 85, 'replies' => 4],
                ['title' => 'Nistkästen im Herbst reinigen – worauf achtet ihr in der Werkbank?', 'body' => 'Ich baue gerade zwei neue Meisenkästen aus unbehandeltem Lärchenholz.', 'author' => 'guenter', 'score' => 6, 'minutes_ago' => 210, 'replies' => 3],
                ['title' => 'Kleine Gartenbank neu lasieren: Pinsel oder Schwamm?', 'body' => 'Unsere alte Holzbank unter dem Apfelbaum braucht dringend einen frischen Anstrich für die nächste Kaffee-Pause im Freien.', 'author' => 'friedrich', 'score' => 1, 'minutes_ago' => 130, 'replies' => 1],
                ['title' => 'Regenwasser richtig sammeln – welche Regentonne taugt im Winter?', 'body' => 'Mir ist letztes Jahr leider der Hahn eingefroren. Wie macht ihr eure Tonnen winterfest?', 'author' => 'dieter', 'score' => 4, 'minutes_ago' => 320, 'replies' => 2],
                ['title' => 'Stumpfe Gartenscheren und Messer richtig schärfen – einfache Tipps', 'body' => 'Mit einem guten Wetzstein und ein wenig Öl halten alte Werkzeuge Jahrzehnte.', 'author' => 'karl', 'score' => 15, 'pinned' => true, 'minutes_ago' => 330, 'replies' => 6],
                ['title' => 'Kräuterkasten auf der Fensterbank: Schnittlauch, Petersilie & Thymian', 'body' => 'Auch ohne großen Garten lässt sich frisches Grün ganz leicht auf dem Balkon oder in der Küche ziehen.', 'author' => 'gertrud', 'score' => 10, 'pinned' => true, 'minutes_ago' => 510, 'replies' => 4],
                ['title' => 'Unsere Ernte-Bilanz vom letzten Sommer: Tomaten, Bohnen und Kürbis', 'body' => 'Ein schöner Rückblick auf das vergangene Gartenjahr zum Schmökern.', 'author' => 'hans', 'score' => 11, 'locked' => true, 'days_ago' => 70, 'replies' => 5],
            ],

            // Tisch #4: Belebt (12 + Flagship Apfelkuchen = 13 Pläusche: 9 aktuell -> Tisch-Pagination, 3 Herzen, 1 Album)
            'rezeptbuechlein-kuechenduft' => [
                ['title' => 'Welche Kartoffelsorte nehmt ihr für einen klassischen Sonntagssalat?', 'body' => 'Nehmt ihr lieber Sieglinde oder Linda – und gehört bei euch warme Fleischbrühe oder Gewürzgurkenwasser an den Salat?', 'author' => 'hans', 'score' => 9, 'minutes_ago' => 25, 'replies' => 5],
                ['title' => 'Schnelles Mittagessen für zwei Personen – was kocht ihr unter der Woche gern?', 'body' => 'Suche einfache Gerichte mit wenig Abwasch, die trotzdem richtig gut schmecken.', 'author' => 'hilde', 'score' => 6, 'minutes_ago' => 120, 'replies' => 4],
                ['title' => 'Bleibt bei euch der Hefeteig im Winter auch manchmal sitzen?', 'body' => 'Stellt ihr die Schüssel auf die warme Heizung oder lieber ins leicht erwärmte Backrohr?', 'author' => 'karl', 'score' => 5, 'minutes_ago' => 300, 'replies' => 6],
                ['title' => 'Saftiger Marmorkuchen für den Nachmittagskaffee: Mit Butter oder Öl?', 'body' => 'Für spontanen Kaffeebesuch backe ich am liebsten einen einfachen Marmorkuchen in der Gugelhupfform. Was macht ihn besonders locker?', 'author' => 'helga', 'score' => 10, 'minutes_ago' => 65, 'replies' => 5],
                ['title' => 'Pflaumenkuchen vom Blech mit Zimtstreuseln – Hefe- oder Quark-Öl-Teig?', 'body' => 'Im Spätsommer gibt es bei uns fast jeden Sonntag frischen Zwetschgenkuchen mit geschlagener Sahne.', 'author' => 'martha', 'score' => 11, 'minutes_ago' => 195, 'replies' => 4],
                ['title' => 'Rhabarberkuchen mit Baiserhaube – wie bleibt der Eischnee schön fest?', 'body' => 'Manchmal bilden sich kleine Zuckertröpfchen auf dem Baiser. Habt ihr einen bewährten Hausfrauen-Trick dagegen?', 'author' => 'gertrud', 'score' => 7, 'minutes_ago' => 260, 'replies' => 3],
                ['title' => 'Kräftige Hühnersuppe wie bei Großmutter – was kommt alles in den Topf?', 'body' => 'Bei nasskaltem Wetter gibt es nichts Besseres als eine langsam gekochte Suppe mit Markklößchen und frischer Petersilie.', 'author' => 'herbert', 'score' => 12, 'minutes_ago' => 340, 'replies' => 6],
                ['title' => 'Käsekuchen ohne Boden: Reißt bei euch die Oberfläche auch manchmal ein?', 'body' => 'Ich lasse den Kuchen nach dem Backen immer im leicht geöffneten Ofen abkühlen, dann bleibt er wunderbar glatt.', 'author' => 'ingrid', 'score' => 8, 'minutes_ago' => 415, 'replies' => 3],
                ['title' => 'Fertig-Puddingpulver oder lieber selbst mit Stärke und Vanille kochen?', 'body' => 'Manche schwören auf die gute alte Tüte, andere rühren lieber alles von Hand an. Was landet bei euch in der Schüssel?', 'author' => 'dieter', 'score' => -2, 'minutes_ago' => 490, 'replies' => 4],
                ['title' => 'Große Sammlung: Bewährte Einkoch- und Marmeladen-Tricks ohne viel Zucker', 'body' => 'Wie Erdbeeren, Zwetschgen und Johannisbeeren im Glas schön fruchtig bleiben und nicht anbrennen.', 'author' => 'martha', 'score' => 13, 'pinned' => true, 'minutes_ago' => 480, 'replies' => 7],
                ['title' => 'Sonntagsbraten wie früher: Die besten Tipps für eine kräftige, dunkle Soße', 'body' => 'Wurzelgemüse richtig anrösten, Tomatenmark kurz mitbraten und ganz ohne Tütchen abrunden.', 'author' => 'herbert', 'score' => 11, 'pinned' => true, 'minutes_ago' => 620, 'replies' => 5],
                ['title' => 'Omas Vanillekipferl-Geheimnis: Puderzucker noch warm darüber?', 'body' => 'Wann wendet ihr die Kipferl in Vanillezucker – sofort nach dem Blech oder erst nach kurzem Abkühlen?', 'author' => 'martha', 'score' => 10, 'locked' => true, 'days_ago' => 55, 'replies' => 4],
            ],

            // Tisch #5: Mittelstark (7 Pläusche inkl. 1 frischer Plausch mit 0 Antworten)
            'nachbarschaftsrat-hilfestunde' => [
                ['title' => 'So vergrößerst du die Schrift auf jedem Tablet in 3 Schritten', 'body' => 'Eine ruhige Schritt-für-Schritt-Erklärung ganz ohne englische Fachwörter.', 'author' => 'brigitte', 'score' => 16, 'pinned' => true, 'minutes_ago' => 60, 'replies' => 6],
                ['title' => 'Vorsicht vor seltsamen Anrufen – wie erkennt man falsche Gewinnversprechen?', 'body' => 'Wir sammeln hier ruhige Tipps, wie man sich am Telefon höflich und sicher schützt.', 'author' => 'werner', 'score' => 14, 'pinned' => true, 'minutes_ago' => 140, 'replies' => 5],
                ['title' => 'Fernseher stellt plötzlich die Untertitel an – wo schaltet man das ab?', 'body' => 'Seit gestern erscheinen bei mir weiße Texte unten im Bild, wie finde ich die passende Taste auf der Fernbedienung?', 'author' => 'hilde', 'score' => 6, 'minutes_ago' => 180, 'replies' => 3],
                ['title' => 'Batterien für Hörgeräte und Fernbedienungen richtig aufbewahren', 'body' => 'Lieber bei Zimmertemperatur im Schrank als im Kühlschrank lagern.', 'author' => 'paul', 'score' => 5, 'minutes_ago' => 290, 'replies' => 2],
                ['title' => 'Kurze Frage: Wie verschicke ich am Handy ein Foto vom Sonntagskuchen an meine Enkel?', 'body' => 'Ich habe vorhin ein schönes Bild gemacht, finde aber den richtigen Knopf zum Weiterleiten noch nicht ganz.', 'author' => 'waltraud', 'score' => 1, 'minutes_ago' => 22, 'replies' => 0],
                ['title' => 'Kaffeemaschine entkalken: Lieber Zitronensäure oder klassischen Essig?', 'body' => 'Meine alte Filtermaschine brummt etwas lauter als sonst – womit pflegt ihr eure Geräte am schonendsten?', 'author' => 'guenter', 'score' => 4, 'minutes_ago' => 240, 'replies' => 4],
                ['title' => 'Alte Briefe und Rechnungen sortieren: Wie lange hebt ihr Unterlagen auf?', 'body' => 'Was darf nach ein paar Jahren ins Altpapier und was gehört sicher in den Ordner?', 'author' => 'otto', 'score' => 7, 'locked' => true, 'days_ago' => 40, 'replies' => 4],
            ],

            // Tisch #6: Mittelstark (6 Pläusche inkl. 2. archiviertem Herzensplausch)
            'lesesessel-raetselstuendchen' => [
                ['title' => 'Unser Dienstags-Rätsel: Welches alte Sprichwort suchen wir?', 'body' => 'Erster Tipp: Es hat etwas mit einem frühen Vogel und dem Handwerk zu tun. Wer löst es zuerst?', 'author' => 'otto', 'score' => 12, 'minutes_ago' => 32, 'replies' => 7],
                ['title' => 'Welche Romane oder Heimatgeschichten haben euch zuletzt gefesselt?', 'body' => 'Ich suche einen schönen Schmöker in großer Schrift für ruhige Abende auf dem Sofa bei einer Tasse Tee oder Kaffee.', 'author' => 'ursula', 'score' => 9, 'minutes_ago' => 95, 'replies' => 4],
                ['title' => 'Kreuzworträtsel-Hilfe: Fluss in Norddeutschland mit 4 Buchstaben?', 'body' => 'Mir fehlt nur noch ein Wort ganz unten rechts in der Sonntagszeitung.', 'author' => 'hilde', 'score' => 4, 'minutes_ago' => 170, 'replies' => 2],
                ['title' => 'Schöne Gedichte zum Auswendiglernen und Weitergeben', 'body' => 'Von Theodor Fontane bis Joseph von Eichendorff – teilt gerne eure liebsten Verse.', 'author' => 'brigitte', 'score' => 14, 'pinned' => true, 'minutes_ago' => 360, 'replies' => 6],
                ['title' => 'Große Winter-Wörterkette 2025 – zum Nachlesen im Album', 'body' => 'Über 80 zusammengesetzte Wörter rund um Winter, Schnee, Kaffee und Kaminfeuer – ein echtes Herzstück im Erinnerungsalbum!', 'author' => 'otto', 'score' => 11, 'pinned' => true, 'locked' => true, 'days_ago' => 50, 'replies' => 5],
                ['title' => 'Unsere liebsten Hörspiele im Radio aus dem letzten Jahr', 'body' => 'Abgeschlossene Sammelrunde voller guter Hör-Empfehlungen für lange Abende.', 'author' => 'klara', 'score' => 6, 'locked' => true, 'days_ago' => 88, 'replies' => 3],
            ],

            // Tisch #7: Ruhiger (5 Pläusche)
            'melodien-musiktruhe' => [
                ['title' => 'Welche Schallplatte habt ihr euch damals als erste gekauft?', 'body' => 'Bei mir war es eine kleine Single vom ersten eigenen Lehrlingsgeld – ein unvergesslicher Moment.', 'author' => 'klara', 'score' => 11, 'minutes_ago' => 40, 'replies' => 5],
                ['title' => 'Sonntagsmelodien im Radio: Welche Sendungen hört ihr noch gerne?', 'body' => 'Zwischen Klassik, Operette und alten Schlagern gibt es am Sonntagvormittag noch echte Perlen.', 'author' => 'otto', 'score' => 7, 'minutes_ago' => 130, 'replies' => 3],
                ['title' => 'Gemeinsames Singen im Chor oder zu Hause – welche Lieder gehören dazu?', 'body' => 'Ob Volkslieder im Frühling oder Abendlieder im Advent, Singen tut der Seele gut.', 'author' => 'martha', 'score' => 9, 'minutes_ago' => 220, 'replies' => 4],
                ['title' => 'Unvergessene Konzertabende und Theaterbesuche aus früheren Jahren', 'body' => 'Erzählt von euren schönsten Erinnerungen im Opernhaus oder im kleinen Dorfsaal.', 'author' => 'klara', 'score' => 13, 'pinned' => true, 'minutes_ago' => 390, 'replies' => 5],
                ['title' => 'Unsere schönsten Advents- und Weihnachtslieder aus dem letzten Jahr', 'body' => 'Gesammelte Liedtitel und Erinnerungen für ruhige Stunden.', 'author' => 'brigitte', 'score' => 12, 'locked' => true, 'days_ago' => 80, 'replies' => 3],
            ],

            // Tisch #8: Mittelstark (6 Pläusche)
            'tierische-weggefaehrten' => [
                ['title' => 'Das Rotkehlchen auf meiner Terrasse kommt jetzt jeden Morgen', 'body' => 'Es pickt ganz zutraulich die Haferflocken direkt neben der Balkontür auf.', 'author' => 'martha', 'score' => 13, 'minutes_ago' => 22, 'replies' => 6],
                ['title' => 'Welches Vogelfutter mögen Meisen und Spatzen bei euch am liebsten?', 'body' => 'Bei mir sind geschälte Sonnenblumenkerne und selbstgemachte Meisenknödel sofort weg.', 'author' => 'waltraud', 'score' => 9, 'minutes_ago' => 75, 'replies' => 4],
                ['title' => 'Unser alter Dackel Bruno liebt seine gemütlichen Nachmittagsrunden', 'body' => 'Mit zwölf Jahren geht alles etwas ruhiger, aber neugierig schnüffeln muss immer sein.', 'author' => 'paul', 'score' => 10, 'minutes_ago' => 160, 'replies' => 3],
                ['title' => 'Eichhörnchen im Walnussbaum beobachtet – was für ein kleiner Kletterkünstler', 'body' => 'Heute früh beim Kaffee habe ich ihm zehn Minuten lang zusehen können, wie es fleißig Vorräte versteckt hat.', 'author' => 'friedrich', 'score' => 5, 'minutes_ago' => 240, 'replies' => 1],
                ['title' => 'Igel im Garten sicher überwintern lassen – kleine Checkliste', 'body' => 'Ein Laubhaufen in einer ruhigen Gartenecke hilft unseren stacheligen Nachbarn enorm.', 'author' => 'hans', 'score' => 15, 'pinned' => true, 'minutes_ago' => 310, 'replies' => 5],
                ['title' => 'Geschichten von treuen Katzen und Wellensittichen aus der Nachbarschaft', 'body' => 'Abgeschlossene Sammelrunde zum Schmökern für alle Tierfreunde.', 'author' => 'waltraud', 'score' => 8, 'locked' => true, 'days_ago' => 35, 'replies' => 4],
            ],

            // Tisch #9: Ruhiger (5 Pläusche)
            'spazierwege-natur' => [
                ['title' => 'Die schönsten Uferwege mit sonnigen Bänken im Frühling', 'body' => 'Ich liebe Strecken, auf denen alle paar hundert Meter eine gemütliche Bank zum Durchschnaufen steht.', 'author' => 'paul', 'score' => 10, 'minutes_ago' => 50, 'replies' => 4],
                ['title' => 'Botanische Gärten und Kurparks als ruhige Ausflugsziele', 'body' => 'Flache Wege, Schatten unter alten Bäumen und oft ein nettes Café für Kaffee und Kuchen direkt am Eingang.', 'author' => 'hans', 'score' => 8, 'minutes_ago' => 140, 'replies' => 3],
                ['title' => 'Welche Frühblüher habt ihr diese Woche schon entdeckt?', 'body' => 'Unter unserer alten Buche leuchten jetzt schon ganze Teppiche aus Schneeglöckchen.', 'author' => 'martha', 'score' => 6, 'minutes_ago' => 230, 'replies' => 2],
                ['title' => 'Tipps für bequeme Wanderschuhe und leichte Gehstöcke', 'body' => 'Worauf achtet ihr beim Kauf, damit die Füße auch nach einer Stunde noch frisch sind?', 'author' => 'paul', 'score' => 12, 'pinned' => true, 'minutes_ago' => 380, 'replies' => 5],
                ['title' => 'Goldene Oktober-Spaziergänge – unsere Eindrücke vom letzten Herbst', 'body' => 'Gesammelte Naturbeobachtungen im Erinnerungsalbum.', 'author' => 'werner', 'score' => 9, 'locked' => true, 'days_ago' => 65, 'replies' => 3],
            ],

            // Tisch #10: Ruhig & ohne Archiv-Einträge (4 Pläusche -> zeigt leeres Erinnerungsalbum!)
            'wohlbefinden-hausmittelchen' => [
                ['title' => 'Frischer Salbeitee mit Honig – was hilft euch bei rauem Hals?', 'body' => 'Bei den ersten kalten Tagen setze ich mir abends immer gleich eine Kanne Salbeitee auf.', 'author' => 'hilde', 'score' => 11, 'minutes_ago' => 35, 'replies' => 5],
                ['title' => 'Kamille, Melisse oder Pfefferminze: Eure liebsten Kräutertees aus dem Garten', 'body' => 'Selbst getrocknete Blätter schmecken einfach viel milder und runder als Teebeutel.', 'author' => 'gertrud', 'score' => 9, 'minutes_ago' => 115, 'replies' => 4],
                ['title' => 'Sanfte Dehnübungen am Morgen auf dem Stuhl – macht ihr das auch?', 'body' => 'Fünf Minuten Schulterkreisen nach dem Aufstehen lockern den Rücken wunderbar auf.', 'author' => 'brigitte', 'score' => 7, 'minutes_ago' => 205, 'replies' => 2],
                ['title' => 'Tipps für einen ruhigen, erholsamen Schlaf ohne schweres Grübeln', 'body' => 'Abends keinen Kaffee mehr und kein aufregendes Fernsehen, sondern ein paar ruhige Seiten im Buch lesen.', 'author' => 'klara', 'score' => 13, 'pinned' => true, 'minutes_ago' => 410, 'replies' => 6],
            ],

            // Tisch #11: Ruhig (4 Pläusche inkl. negativem Score)
            'handarbeit-bastelstube' => [
                ['title' => 'Warme Wollsocken stricken: Welche Fersen-Technik nutzt ihr?', 'body' => 'Strickt ihr lieber die klassische Käppchenferse oder die Bumerangferse?', 'author' => 'ingrid', 'score' => 10, 'minutes_ago' => 42, 'replies' => 5],
                ['title' => 'Alte Holzfiguren restaurieren und liebevoll neu bemalen', 'body' => 'Auf dem Dachboden habe ich einen kleinen Nussknacker gefunden, der neue Farbe braucht.', 'author' => 'guenter', 'score' => 6, 'minutes_ago' => 150, 'replies' => 2],
                ['title' => 'Fertige Bastel-Sets aus dem Laden – sparen Zeit oder nehmen sie den Spaß?', 'body' => 'Ich persönlich greife lieber zu eigenem Holz und Garn, aber manche finden die Komplettpakete ganz praktisch.', 'author' => 'dieter', 'score' => -2, 'minutes_ago' => 250, 'replies' => 3],
                ['title' => 'Gehäkelte Topflappen und Tischdeckchen – zeitlose Klassiker für die Küche', 'body' => 'Aus dicker Baumwolle gehäkelt halten sie ewig und sind tolle kleine Geschenke zur Kaffeetafel.', 'author' => 'ingrid', 'score' => 12, 'pinned' => true, 'minutes_ago' => 440, 'replies' => 4],
                ['title' => 'Unsere Weihnachts-Basteleien aus dem vergangenen Winter', 'body' => 'Strohsterne, Fröbelsterne und selbstgezogene Bienenwachskerzen zum Nachlesen.', 'author' => 'martha', 'score' => 9, 'locked' => true, 'days_ago' => 75, 'replies' => 3],
            ],

            // Tisch #12: Ruhig (5 Pläusche inkl. -3 Score für „Nach Gegenstimmen“)
            'weltgeschehen-politik' => [
                ['title' => 'Bürgerbus und Nahverkehr im Landkreis – wie klappt das bei euch?', 'body' => 'Bei uns fährt seit Herbst zweimal täglich ein kleiner Rufbus bis zum Marktplatz. Wie sind eure Erfahrungen?', 'author' => 'werner', 'score' => 12, 'minutes_ago' => 30, 'replies' => 5],
                ['title' => 'Wochenmärkte und kleine Dorfläden erhalten – was funktioniert vor Ort?', 'body' => 'Ein Treffpunkt im Ort ist so wichtig für alle, die nicht weit fahren möchten.', 'author' => 'brigitte', 'score' => 9, 'minutes_ago' => 105, 'replies' => 4],
                ['title' => 'Parkgebühren in der Innenstadt erneut erhöht – wie kommt ihr noch gut hinein?', 'body' => 'Viele ältere Menschen weichen deshalb schon auf Einkaufszentren am Stadtrand aus, was den kleinen Läden schadet.', 'author' => 'dieter', 'score' => -3, 'minutes_ago' => 215, 'replies' => 6],
                ['title' => 'Gesprächskultur am Runden Tisch: Sachlich, ruhig und respektvoll', 'body' => 'Hier hören wir einander zu und bleiben immer höflich – auch wenn man mal verschiedener Meinung ist.', 'author' => 'heinrich', 'score' => 15, 'pinned' => true, 'minutes_ago' => 370, 'replies' => 4],
                ['title' => 'Rückblick auf die kommunale Bürgerversammlung im letzten Herbst', 'body' => 'Zusammenfassung der wichtigsten Ergebnisse für unsere Nachbarschaft.', 'author' => 'karl', 'score' => 7, 'locked' => true, 'days_ago' => 42, 'replies' => 2],
            ],
        ];
    }
}
