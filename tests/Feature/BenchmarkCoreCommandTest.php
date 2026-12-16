<?php

it('menjalankan benchmark core dalam mode json', function () {
    $this->artisan('benchmark:core', [
        '--iterations' => 1,
        '--warmup' => 0,
        '--budget' => 10000,
        '--json' => true,
    ])->assertSuccessful();
});
