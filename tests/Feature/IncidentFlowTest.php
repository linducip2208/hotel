<?php

use App\Models\IncidentFollowup;
use App\Models\IncidentReport;
use App\Models\Property;
use App\Services\Security\IncidentService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Incident Hotel', 'slug' => 'incident-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(IncidentService::class);
});

it('creates injury and loss reports as open with unique numbers', function () {
    $injury = $this->svc->create($this->property, [
        'incident_type' => 'guest_injury',
        'severity' => 'medium',
        'location' => 'Lobby tangga',
        'incident_date' => now(),
        'description' => 'Tamu terpeleset di lobby.',
    ]);

    $loss = $this->svc->create($this->property, [
        'incident_type' => 'theft',
        'severity' => 'high',
        'location' => 'Kamar 101',
        'incident_date' => now(),
        'description' => 'Tamu melaporkan kehilangan laptop.',
    ]);

    expect($injury->status)->toBe('open')
        ->and($loss->status)->toBe('open')
        ->and($injury->report_number)->toStartWith('INC-')
        ->and($loss->report_number)->toStartWith('INC-')
        ->and($injury->report_number)->not->toBe($loss->report_number);
    expect(IncidentReport::where('property_id', $this->property->id)->count())->toBe(2);
});

it('escalates severity and reflects critical stats', function () {
    $report = $this->svc->create($this->property, [
        'incident_type' => 'theft',
        'severity' => 'medium',
        'incident_date' => now(),
        'description' => 'Kehilangan dompet.',
    ]);

    $report->update(['severity' => 'critical', 'status' => 'investigating']);
    $report->refresh();

    expect($report->severity)->toBe('critical')
        ->and($report->status)->toBe('investigating');

    $stats = $this->svc->getStats($this->property);
    expect($stats['critical'])->toBe(1)
        ->and($stats['investigating'])->toBe(1)
        ->and($stats['total'])->toBe(1);
});

it('adds followup, completes it, and resolve closes the report', function () {
    $report = $this->svc->create($this->property, [
        'incident_type' => 'guest_injury',
        'severity' => 'high',
        'incident_date' => now(),
        'description' => 'Tamu cedera ringan.',
    ]);

    $followup = $this->svc->addFollowup($this->property, $report, [
        'action' => 'Hubungi tamu dan tawarkan ganti rugi.',
        'due_date' => now()->addDay()->toDateString(),
    ]);
    expect($followup->incident_report_id)->toBe($report->id)
        ->and($followup->completed_at)->toBeNull();

    $followup = $this->svc->completeFollowup($followup);
    expect($followup->completed_at)->not->toBeNull();

    $report = $this->svc->resolve($report, [
        'resolution' => 'Tamu menerima kompensasi, kasus selesai.',
        'close_permanently' => true,
    ]);
    expect($report->status)->toBe('closed')
        ->and($report->resolution)->toContain('kompensasi')
        ->and($report->resolved_at)->not->toBeNull();
});

it('lists overdue reminders', function () {
    $report = $this->svc->create($this->property, [
        'incident_type' => 'theft',
        'severity' => 'high',
        'incident_date' => now(),
        'description' => 'Kehilangan barang.',
    ]);

    $overdue = $this->svc->addFollowup($this->property, $report, [
        'action' => 'Cek CCTV lantai 2.',
        'due_date' => now()->subDay()->toDateString(),
    ]);

    $done = $this->svc->addFollowup($this->property, $report, [
        'action' => 'Lapor polisi.',
        'due_date' => now()->subDays(2)->toDateString(),
    ]);
    $this->svc->completeFollowup($done);

    expect($overdue->fresh()->isOverdue())->toBeTrue()
        ->and($done->fresh()->isOverdue())->toBeFalse();

    $overdueList = IncidentFollowup::where('property_id', $this->property->id)
        ->whereNull('completed_at')
        ->whereDate('due_date', '<', now()->toDateString())
        ->get();

    expect($overdueList)->toHaveCount(1)
        ->and($overdueList->first()->id)->toBe($overdue->id);
});
