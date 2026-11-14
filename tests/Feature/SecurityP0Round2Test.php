<?php

use App\Http\Middleware\InitializeTenancy;
use App\Jobs\RenderRoomImageJob;
use App\Models\AiUsageLog;
use App\Models\ChartOfAccount;
use App\Models\Folio;
use App\Models\FolioPayment;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Accounting\JournalPoster;
use App\Services\Ai\AiUsageTracker;
use App\Services\Media\ComfyUIImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

function makeP0Property(string $slug): Property
{
    return Property::create([
        'name' => 'P0 '.$slug, 'slug' => 'p0-'.$slug, 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
}

it('ignores X-Tenant-ID header for guests', function () {
    config()->set('hotel.mode', 'saas');
    $mw = app(InitializeTenancy::class);
    $req = Request::create('/panel', 'GET');
    $req->headers->set('X-Tenant-ID', 'someone-elses-id');
    $ref = new ReflectionMethod($mw, 'resolveTenant');
    $ref->setAccessible(true);
    // Guest tanpa domain cocok -> null (header diabaikan, bukan Tenant::find).
    expect($ref->invoke($mw, $req))->toBeNull();
});

it('postFolioPayment is idempotent for the same payment', function () {
    $p = makeP0Property('folio');
    ChartOfAccount::create(['property_id' => $p->id, 'code' => '1-1010', 'name' => 'Cash', 'type' => 'asset', 'normal_balance' => 'debit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $p->id, 'code' => '1-1020', 'name' => 'Bank', 'type' => 'asset', 'normal_balance' => 'debit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $p->id, 'code' => '1-1100', 'name' => 'Piutang', 'type' => 'asset', 'normal_balance' => 'debit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $p->id, 'code' => '6-1070', 'name' => 'MDR', 'type' => 'expense', 'normal_balance' => 'debit', 'is_active' => true]);

    $roomType = RoomType::create(['property_id' => $p->id, 'code' => 'STD', 'name' => 'STD', 'slug' => 'std-p0', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
    $room = Room::create(['property_id' => $p->id, 'room_type_id' => $roomType->id, 'number' => 'P01', 'floor' => 1, 'status' => 'vacant']);
    $folio = Folio::create(['property_id' => $p->id, 'folio_no' => 'F-P0-1', 'room_id' => $room->id, 'status' => 'open', 'total' => 500000]);
    $folioSvc = app(\App\Services\Fo\FolioService::class);
    $pay = $folioSvc->postPayment($folio, ['amount' => 500000, 'method' => 'cash']);

    $svc = app(JournalPoster::class);
    $e1 = $svc->postFolioPayment($folio, $pay);
    $e2 = $svc->postFolioPayment($folio, $pay);

    expect($e1->id)->toBe($e2->id)
        ->and(\App\Models\JournalEntry::where('source_type', 'folio_payment')->where('source_id', $pay->id)->count())->toBe(1);
});

it('blocks AI usage when monthly token budget exceeded', function () {
    $p = makeP0Property('ai');
    $p->forceFill(['ai_monthly_token_budget' => 1000])->save();
    AiUsageLog::create(['property_id' => $p->id, 'feature' => 'ai_concierge', 'prompt_tokens' => 900, 'completion_tokens' => 50]);

    $tracker = app(AiUsageTracker::class);
    expect($tracker->allowed($p->fresh(), 'ai_concierge', 1000)['allowed'])->toBeFalse()
        ->and($tracker->allowed($p->fresh(), 'ai_concierge', 10)['allowed'])->toBeTrue();

    $log = $tracker->record($p, 'ai_concierge', ['provider' => 'test', 'model' => 't-1', 'prompt_tokens' => 5, 'completion_tokens' => 5]);
    expect($log->exists)->toBeTrue()->and($log->feature)->toBe('ai_concierge');
});

it('renders image via ComfyUI fake and queues job', function () {
    Http::fake([
        '*/prompt' => Http::response(['prompt_id' => 'abc123'], 200),
        '*/history/*' => Http::response(['abc123' => ['outputs' => ['9' => ['images' => [['filename' => 'out.png', 'subfolder' => '', 'type' => 'output']]]]]], 200),
        '*/view*' => Http::response('PNGDATA', 200),
    ]);
    Queue::fake();

    $svc = app(ComfyUIImageService::class);
    $res = $svc->render('luxury hotel room, morning light', ['seed' => 7]);
    expect($res['ok'])->toBeTrue()->and($res['seed'])->toBe(7);

    RenderRoomImageJob::dispatch(1, 'luxury hotel room');
    Queue::assertPushed(RenderRoomImageJob::class);
});
