<?php

use App\Models\CustomReport;
use App\Models\Folio;
use App\Models\FolioCharge;
use App\Models\Property;
use App\Models\User;
use App\Services\Reports\CustomReportService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->property = Property::create([
        'name' => 'Custom Report Hotel', 'slug' => 'custom-report-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'Report Builder', 'email' => 'custom-report@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    $this->svc = app(CustomReportService::class);
});

it('menyimpan definisi custom report beserta daftar widget', function () {
    $response = $this->post(route('panel.reports.custom-reports.store'), [
        'name' => 'Laporan Operasional Mingguan',
        'category' => 'operations',
        'widgets' => ['channel_mix', 'guest_demographics', 'arrival_departure'],
        'is_public' => false,
    ]);

    $response->assertRedirect(route('panel.reports.custom-reports.index'));

    $this->assertDatabaseHas('custom_reports', [
        'property_id' => $this->property->id,
        'name' => 'Laporan Operasional Mingguan',
        'category' => 'operations',
    ]);

    $report = CustomReport::where('property_id', $this->property->id)->first();
    expect($report->widgets)
        ->toBe(['channel_mix', 'guest_demographics', 'arrival_departure'])
        ->and($report->created_by_user_id)->toBe($this->user->id);

    $this->get(route('panel.reports.custom-reports.show', $report->id))->assertOk();
});

it('eksekusi widget revenue_breakdown hanya menghitung baris dalam filter tanggal', function () {
    $folio = Folio::create([
        'property_id' => $this->property->id,
        'folio_no' => 'F-TEST-001',
        'type' => 'guest',
        'status' => 'open',
        'currency' => 'IDR',
    ]);

    FolioCharge::create([
        'folio_id' => $folio->id,
        'property_id' => $this->property->id,
        'charge_date' => now()->toDateString(),
        'description' => 'Room charge',
        'category' => 'room',
        'qty' => 1,
        'unit_price' => 750000,
        'amount' => 750000,
        'created_at' => now(),
    ]);
    FolioCharge::create([
        'folio_id' => $folio->id,
        'property_id' => $this->property->id,
        'charge_date' => now()->subMonths(2)->toDateString(),
        'description' => 'FnB lama di luar jendela filter',
        'category' => 'fnb',
        'qty' => 1,
        'unit_price' => 500000,
        'amount' => 500000,
        'created_at' => now()->subMonths(2),
    ]);

    $report = CustomReport::create([
        'property_id' => $this->property->id,
        'name' => 'Laporan Finance',
        'category' => 'finance',
        'widgets' => ['revenue_breakdown'],
        'created_by_user_id' => $this->user->id,
        'is_public' => false,
    ]);

    $data = $this->svc->getWidgetData($this->property, 'revenue_breakdown');

    expect($data['labels'])->toContain('room')
        ->and($data['labels'])->not->toContain('fnb');

    $roomIndex = array_search('room', $data['labels']);
    expect((float) $data['data'][$roomIndex])->toEqual(750000.0);

    $this->get(route('panel.reports.custom-reports.widget-data', 'revenue_breakdown'))
        ->assertOk()
        ->assertJsonFragment(['room']);

    $this->get(route('panel.reports.custom-reports.show', $report->id))->assertOk();
});

it('tanpa data mengembalikan struktur kosong yang valid', function () {
    $emptyProperty = Property::create([
        'name' => 'Empty Hotel', 'slug' => 'empty-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 2, 'is_active' => true,
    ]);

    $channel = $this->svc->getWidgetData($emptyProperty, 'channel_mix');
    expect($channel)->toHaveKeys(['labels', 'data'])
        ->and($channel['labels'])->toBe([])
        ->and($channel['data'])->toBe([]);

    $demo = $this->svc->getWidgetData($emptyProperty, 'guest_demographics');
    expect($demo)->toHaveKeys(['labels', 'data'])
        ->and($demo['labels'])->toBe([])
        ->and($demo['data'])->toBe([]);

    $breakdown = $this->svc->getWidgetData($emptyProperty, 'revenue_breakdown');
    expect($breakdown)->toHaveKeys(['labels', 'data'])
        ->and($breakdown['labels'])->toBe([])
        ->and($breakdown['data'])->toBe([]);

    $flow = $this->svc->getWidgetData($emptyProperty, 'arrival_departure');
    expect($flow)->toMatchArray(['arrivals' => 0, 'departures' => 0, 'in_house' => 0]);

    expect($this->svc->getWidgetData($emptyProperty, 'widget_tidak_ada'))->toBe([]);
});
