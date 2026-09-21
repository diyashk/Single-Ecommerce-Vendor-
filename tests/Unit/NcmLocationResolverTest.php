<?php

namespace Tests\Unit;

use App\Models\Address;
use App\Models\Setting;
use App\Services\NcmLocationResolver;
use App\Services\NcmShipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\HasNcmSetup;
use Tests\TestCase;

class NcmLocationResolverTest extends TestCase
{
    use HasNcmSetup, RefreshDatabase;

    protected NcmLocationResolver $resolver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpNcm();

        $this->resolver = app(NcmLocationResolver::class);
    }

    protected function seedBranches(array $branches): void
    {
        cache()->forget('ncm_branches_all');
        cache()->forever('ncm_branches_all', $branches);
    }

    protected function makeAddress(string $city, string $state): Address
    {
        return Address::make([
            'city' => $city,
            'state' => $state,
        ]);
    }

    public function test_returns_null_when_ncm_disabled(): void
    {
        Setting::set('ncm_enabled', '0');

        $result = $this->resolver->resolve($this->makeAddress('Kathmandu', 'Bagmati'));

        $this->assertNull($result);
    }

    public function test_returns_null_when_no_branches(): void
    {
        $this->seedBranches([]);

        $result = $this->resolver->resolve($this->makeAddress('Kathmandu', 'Bagmati'));

        $this->assertNull($result);
    }

    public function test_returns_null_when_city_and_state_empty(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'TINKUNE', 'district' => 'Kathmandu', 'code' => 'TINK', 'address' => 'Tinkune'],
        ]);

        $result = $this->resolver->resolve($this->makeAddress('', ''));

        $this->assertNull($result);
    }

    public function test_returns_null_when_no_branch_matches(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'TINKUNE', 'district' => 'Kathmandu', 'code' => 'TINK', 'address' => 'Tinkune'],
        ]);

        $result = $this->resolver->resolve($this->makeAddress('Tikapur', 'Sudurpashchim'));

        $this->assertNull($result);
    }

    public function test_exact_city_equals_branch_name_wins_over_district_match(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'TINKUNE', 'district' => 'Kathmandu', 'code' => 'TINK', 'address' => 'Tinkune'],
            ['id' => 2, 'name' => 'POKHARA', 'district' => 'Kaski', 'code' => 'PKR', 'address' => 'Pokhara'],
            ['id' => 3, 'name' => 'TINKATH', 'district' => 'Kaski', 'code' => 'TNK', 'address' => 'Somewhere'],
        ]);

        // City "Pokhara" exactly equals branch name POKHARA (100).
        // TINKATH only matches via district Kaski (90).
        $result = $this->resolver->resolve($this->makeAddress('Pokhara', 'Gandaki'));

        $this->assertNotNull($result);
        $this->assertSame('POKHARA', $result['name']);
        $this->assertSame('Kaski', $result['district']);
    }

    public function test_city_equals_district_scores_higher_than_address_containment(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'TINKUNE', 'district' => 'Kathmandu', 'code' => 'TINK', 'address' => 'Tinkune'],
            ['id' => 2, 'name' => 'KTMPLAZA', 'district' => 'Lalitpur', 'code' => 'KTM', 'address' => 'Kathmandu Plaza'],
        ]);

        // Both branches: TINKUNE city==district (90), KTMPLAZA address contains city (70).
        $result = $this->resolver->resolve($this->makeAddress('Kathmandu', 'Bagmati'));

        $this->assertNotNull($result);
        $this->assertSame('TINKUNE', $result['name']);
    }

    public function test_address_containing_city_matches(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'NEPAL POST', 'district' => 'Kavrepalanchok', 'code' => 'NPT', 'address' => 'Kathmandu Road 42'],
        ]);

        $result = $this->resolver->resolve($this->makeAddress('Kathmandu', 'Bagmati'));

        $this->assertNotNull($result);
        $this->assertSame('NEPAL POST', $result['name']);
    }

    public function test_branch_name_containing_city_matches(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'BUTWAL HUB', 'district' => 'Rupandehi', 'code' => 'BTL', 'address' => 'Main Road'],
        ]);

        $result = $this->resolver->resolve($this->makeAddress('Butwal', 'Lumbini'));

        $this->assertNotNull($result);
        $this->assertSame('BUTWAL HUB', $result['name']);
    }

    public function test_district_containing_city_matches(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'MAIN EXPRESS', 'district' => 'Rupandehi District', 'code' => 'RUP', 'address' => 'Bhairahawa'],
        ]);

        $result = $this->resolver->resolve($this->makeAddress('Rupandehi', 'Lumbini'));

        $this->assertNotNull($result);
        $this->assertSame('MAIN EXPRESS', $result['name']);
    }

    public function test_state_matching_district_falls_back(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'TINKUNE', 'district' => 'Kathmandu', 'code' => 'TINK', 'address' => 'Tinkune'],
            ['id' => 2, 'name' => 'POKHARA', 'district' => 'Kaski', 'code' => 'PKR', 'address' => 'Pokhara'],
        ]);

        // Unknown city, but state "Kaski" matches POKHARA district (20).
        $result = $this->resolver->resolve($this->makeAddress('UnknownVillage', 'Kaski'));

        $this->assertNotNull($result);
        $this->assertSame('POKHARA', $result['name']);
    }

    public function test_normalizes_case_and_whitespace(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => '  Pokhara   ', 'district' => 'KASKI', 'code' => 'PKR', 'address' => 'Pokhara City'],
        ]);

        $result = $this->resolver->resolve($this->makeAddress('  POKHARA  ', '  kaski  '));

        $this->assertNotNull($result);
        $this->assertSame('  Pokhara   ', $result['name']);
    }

    public function test_normalizes_special_characters_before_matching(): void
    {
        $this->seedBranches([
            ['id' => 1, 'name' => 'Kathmandu - (KTM) Hub', 'district' => 'Lalitpur', 'code' => 'KTM', 'address' => 'Some Street'],
        ]);

        // "kathmandu - (ktm) hub" normalizes to "kathmandu ktm hub".
        // "kathmandu" === district "lalitpur"? No. address contains "kathmandu"? No.
        // branchName contains city "kathmandu"? Yes => 60.
        $result = $this->resolver->resolve($this->makeAddress('Kathmandu', 'Bagmati'));

        $this->assertNotNull($result);
        $this->assertSame('Kathmandu - (KTM) Hub', $result['name']);
    }

    public function test_returns_null_when_branch_lookup_throws(): void
    {
        $shipments = $this->createMock(NcmShipmentService::class);
        $shipments->expects($this->once())->method('isEnabled')->willReturn(true);
        $shipments->expects($this->once())->method('branches')->willThrowException(new \Exception('boom'));

        $resolver = new NcmLocationResolver($shipments);

        $this->assertNull($resolver->resolve($this->makeAddress('Kathmandu', 'Bagmati')));
    }
}
