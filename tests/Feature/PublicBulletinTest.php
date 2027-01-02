<?php

namespace Tests\Feature;

use App\Portal\AggregateReader;
use App\Statistics\Experimentum;
use Illuminate\Support\Carbon;
use Tests\TestCase;

final class PublicBulletinTest extends TestCase
{
    private string $path;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-04-15 12:00:00 UTC'));
        $this->path = sys_get_temp_dir().'/polis-'.bin2hex(random_bytes(12)).'.json';
        config(['polis.aggregates' => $this->path]);
    }

    protected function tearDown(): void
    {
        if (is_file($this->path)) {
            unlink($this->path);
        }
        parent::tearDown();
    }

    private function fixture(): array
    {
        $row = [
            'population' => 1357, 'employed' => 700, 'unemployed' => null,
            'month' => 12, 'balance_cent' => 0, 'cash_cent' => 900,
            'debt_cent' => 200, 'forecast_gaps' => 0, 'review' => 'WAIT',
        ];

        return [
            'version' => 1, 'status' => 'verified', 'verified_at' => '2026-04-15T10:00:00Z',
            'cycles' => [$row, array_replace($row, [
                'month' => 24, 'cash_cent' => 500, 'balance_cent' => -400, 'review' => 'FAVOURABLE',
            ])],
        ];
    }

    public function test_unavailable_edition_is_explicit_and_never_uses_a_fictitious_date(): void
    {
        $this->get('/')->assertOk()->assertSee('Dati dimostrativi')->assertSee('Raccolta verificata assente')->assertDontSee('<time', false);
        $this->get('/bollettino')->assertOk()->assertSee('n.d.')->assertSee('0,00 UM');
        $this->get('/bollettino/20260415100000.csv')->assertStatus(409);
        $csv = $this->get('/bollettino/demo.csv')->assertOk()->streamedContent();
        self::assertStringContainsString('demo,144,-74642925,0,207469255,,,,12,EXCLUDED', $csv);
    }

    public function test_verified_edition_does_not_replace_the_teaching_material_or_the_scientific_archive(): void
    {
        file_put_contents($this->path, json_encode($this->fixture(), JSON_THROW_ON_ERROR));
        $this->get('/')->assertOk()->assertSee('15/04/2026 10:00 UTC')->assertDontSee('Dati dimostrativi');
        $this->get('/bollettino')->assertOk()->assertSee('Aggregati verificati')->assertSee('1.357')
            ->assertSee('n.d.')->assertSee('20260415100000.csv')->assertDontSee('M144');
        $this->get('/citta')->assertOk()->assertSee('Dati dimostrativi')->assertSee('M144');
        $this->get('/ricerca/esperimenti/statistiche.json')->assertOk()->assertHeader('X-Experimentum-Export-SHA256', Experimentum::HASH);
        $csv = $this->get('/bollettino/20260415100000.csv')->assertOk()->streamedContent();
        self::assertStringContainsString('20260415100000,24,-400,500,200,1357,700,,0,FAVOURABLE', $csv);
        self::assertSame(1, app(AggregateReader::class)->read()->opinions());
        $this->get('/bollettino/20260415110000.csv')->assertStatus(409);
    }

    public function test_expired_collection_retains_only_its_verification_date(): void
    {
        file_put_contents($this->path, json_encode($this->fixture(), JSON_THROW_ON_ERROR));
        $this->travel(22)->hours();
        $this->get('/bollettino')->assertSee('Aggregati verificati');
        $this->travel(1)->second();
        $this->get('/bollettino')->assertSee('Raccolta obsoleta')->assertSee('15/04/2026 10:00 UTC')
            ->assertSee('Dati dimostrativi')->assertDontSee('1.357');
        $this->get('/bollettino/20260415100000.csv')->assertStatus(409);
    }

    public function test_malformed_unapproved_or_inconsistent_collections_are_rejected_in_full(): void
    {
        $reader = app(AggregateReader::class);
        $data = $this->fixture();
        foreach (['{', 'null', '[]', str_repeat(' ', 262145).json_encode($data)] as $raw) {
            file_put_contents($this->path, $raw);
            self::assertSame('invalid', $reader->read()->status);
        }
        foreach ([
            ['version' => 2], ['status' => 'draft'], ['verified_at' => '2026-02-31T12:00:00Z'],
            ['verified_at' => '2026-04-15T12:01:00Z'], ['verified_at' => "bad\0date"], ['cycles' => []],
            ['people' => []], ['cycles' => [null]],
        ] as $changes) {
            file_put_contents($this->path, json_encode(array_replace($data, $changes), JSON_THROW_ON_ERROR));
            self::assertSame('invalid', $reader->read()->status);
        }
        foreach ([
            ['review' => '<script>'], ['review' => []], ['balance_cent' => 1], ['cash_cent' => -1],
            ['population' => '1357'], ['population' => 1], ['employed' => false], ['unemployed' => 900],
            ['month' => 12], ['month' => 36], ['forecast_gaps' => -1], ['people' => []],
        ] as $changes) {
            $bad = $data;
            $bad['cycles'][1] = array_replace($bad['cycles'][1], $changes);
            file_put_contents($this->path, json_encode($bad, JSON_THROW_ON_ERROR));
            self::assertSame('invalid', $reader->read()->status);
        }
        $this->get('/bollettino')->assertOk()->assertSee('Raccolta non valida')->assertDontSee('1.357');
    }

    public function test_social_series_and_promulgated_laws(): void
    {
        $data = $this->fixture();
        $data['version'] = 2;
        foreach ($data['cycles'] as $index => $cycle) {
            $data['cycles'][$index] = $cycle + ['mortality' => 8.5, 'wellbeing' => null];
        }
        file_put_contents($this->path, json_encode($data, JSON_THROW_ON_ERROR));
        $this->get('/citta')->assertOk()->assertSee('8.5')->assertSee('Aggregati verificati');
        $this->get('/bollettino')->assertDontSee('Articolo di prova');
        config(['polis.promulgated_laws' => [[
            'number' => 1, 'title' => 'Prova', 'approved_on' => '01/01/2026',
            'promulgated_on' => '02/01/2026', 'reference' => 'TEST',
            'articles' => [['title' => 'Articolo di prova', 'paragraphs' => ['Testo <test>']]],
        ]]]);
        $this->get('/bollettino')->assertSee('Approvata il 01/01/2026')->assertSee('Articolo di prova')->assertSee('Testo <test>');
        $data['cycles'][0]['wellbeing'] = 101;
        file_put_contents($this->path, json_encode($data, JSON_THROW_ON_ERROR));
        $this->get('/')->assertSee('Raccolta non valida');
    }

    public function test_new_pages_are_stateless_read_only_and_listed_in_the_sitemap(): void
    {
        $this->get('/gioca')->assertNotFound();
        $sitemap = $this->get('/sitemap.xml')->assertOk();
        foreach (['/citta', '/fondamenti', '/storie/crisi-del-credito', '/storie/credito-di-emergenza', '/bollettino', '/ricerca', '/stampa'] as $path) {
            $sitemap->assertSee($path.'</loc>', false);
            $this->get($path)->assertOk()->assertHeaderMissing('Set-Cookie')->assertHeader('Content-Security-Policy');
            $this->post($path)->assertMethodNotAllowed();
        }
        $this->get('/storage/app/polis/aggregates-v1.json')->assertNotFound();
        $this->get('/ricerca')->assertSee('Nessun risultato comparativo verificato')->assertSee('Eurostat');
    }
}
