<?php

namespace Tests\Feature;

use Tests\TestCase;

class GeneralDownloadRateLimitTest extends TestCase
{
    public function test_general_download_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('downloads.general'), [])->assertSessionHasErrors();
        }

        $this->post(route('downloads.general'), [])->assertTooManyRequests();
    }
}
