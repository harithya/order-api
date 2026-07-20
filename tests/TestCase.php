<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * @method \Illuminate\Testing\TestResponse getJson(string $uri, array $headers = [])
 * @method \Illuminate\Testing\TestResponse postJson(string $uri, array $data = [], array $headers = [])
 * @method \Illuminate\Testing\TestResponse putJson(string $uri, array $data = [], array $headers = [])
 * @method \Illuminate\Testing\TestResponse patchJson(string $uri, array $data = [], array $headers = [])
 * @method \Illuminate\Testing\TestResponse deleteJson(string $uri, array $data = [], array $headers = [])
 */
abstract class TestCase extends BaseTestCase
{
    //
}
