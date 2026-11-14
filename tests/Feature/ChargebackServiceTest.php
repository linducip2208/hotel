<?php

use App\Models\Chargeback;
use App\Models\Folio;
use App\Models\FolioPayment;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Finance\ChargebackService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'CB Hotel', 'slug' => 'cb-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $rt = RoomType::create(['property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD', 'slug' => 'std-cb', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
    $room = Room::create(['property_id' => $this->property->id, 'room_type_id' => $rt->id, 'number' => 'C01', 'floor' => 1, 'status' => 'vacant']);
    $folio = Folio::create(['property_id' => $this->property->id, 'folio_no' => 'F-CB-1', 'room_id' => $room->id, 'status' => 'open', 'total' => 750000]);
    $this->payment = FolioPayment::create([
        'folio_id' => $folio->id, 'property_id' => $this->property->id,
        'payment_date' => now()->toDateString(), 'amount' => 750000, 'method' => 'card',
        'reference_no' => 'XND-1',
    ]);
    $this->svc = app(ChargebackService::class);
});

it('runs the full dispute lifecycle: open → evidence → review → won', function () {
    $cb = $this->svc->register($this->property, $this->payment, ['reason_code' => '10.4', 'card_brand' => 'visa', 'card_last_4' => '4242']);
    expect($cb->status)->toBe('open')->and((float) $cb->amount)->toBe(750000.0);

    $ev = $this->svc->addEvidence($cb, ['evidence_type' => 'receipt', 'file_path' => 'evidence/rcpt.pdf']);
    expect($ev->chargeback_id)->toBe($cb->id);

    $cb = $this->svc->submitResponse($cb);
    expect($cb->status)->toBe('under_review')->and($cb->response_submitted_at)->not->toBeNull();

    $cb = $this->svc->recordOutcome($cb, 'won');
    expect($cb->status)->toBe('won')->and((float) $cb->recovered_amount)->toBe(750000.0);
});

it('records a lost dispute with zero recovery and computes stats', function () {
    $cb = $this->svc->register($this->property, $this->payment, ['reason_code' => '13.1']);
    $this->svc->recordOutcome($cb, 'lost');
    $open = $this->svc->register($this->property, $this->payment, ['reason_code' => '10.4']);

    $stats = $this->svc->getStats($this->property);
    expect($stats['open'])->toBe(1)->and($stats['lost'])->toBe(1)
        ->and($stats['win_rate'])->toBe(0.0)
        ->and((float) $stats['total_amount'])->toBe(1500000.0);
    expect($open->evidence_deadline)->not->toBeNull();
});

it('flags overdue and due-this-week evidence deadlines', function () {
    $this->svc->register($this->property, $this->payment, ['evidence_deadline' => now()->subDay()->toDateString()]);
    $this->svc->register($this->property, $this->payment, ['evidence_deadline' => now()->addDays(3)->toDateString()]);
    $this->svc->register($this->property, $this->payment, ['evidence_deadline' => now()->addMonths(2)->toDateString()]);

    $alerts = $this->svc->getDeadlineAlerts($this->property);
    expect($alerts['overdue'])->toBe(1)->and($alerts['due_this_week'])->toBe(1);
    expect(Chargeback::where('property_id', $this->property->id)->count())->toBe(3);
});
