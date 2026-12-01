<?php

namespace Damoscky\Ecommerce\Tests\Unit\Services;

use Damoscky\Ecommerce\Services\TransRef;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TransRefTest extends TestCase
{
    #[Test]
    public function it_returns_a_string(): void
    {
        $this->assertIsString(TransRef::getHashedToken());
    }

    #[Test]
    public function it_generates_a_25_character_token_by_default(): void
    {
        $this->assertSame(25, strlen(TransRef::getHashedToken()));
    }

    #[Test]
    #[DataProvider('lengthProvider')]
    public function it_generates_a_token_of_the_requested_length(int $length): void
    {
        $this->assertSame($length, strlen(TransRef::getHashedToken($length)));
    }

    public static function lengthProvider(): array
    {
        return [
            'single character' => [1],
            'short' => [8],
            'medium' => [32],
            'long' => [100],
        ];
    }

    #[Test]
    public function it_returns_an_empty_string_when_length_is_zero(): void
    {
        $this->assertSame('', TransRef::getHashedToken(0));
    }

    #[Test]
    public function it_only_contains_alphanumeric_characters(): void
    {
        // Long token so every position in the pool is likely to be exercised.
        $token = TransRef::getHashedToken(1000);

        $this->assertMatchesRegularExpression('/^[0-9a-zA-Z]+$/', $token);
    }

    #[Test]
    public function it_is_safe_to_use_in_a_url_without_encoding(): void
    {
        $token = TransRef::getHashedToken();

        $this->assertSame($token, rawurlencode($token));
    }

    #[Test]
    public function it_generates_unique_tokens_across_many_calls(): void
    {
        $tokens = [];
        for ($i = 0; $i < 1000; $i++) {
            $tokens[] = TransRef::getHashedToken();
        }

        $this->assertCount(1000, array_unique($tokens));
    }

    #[Test]
    public function it_uses_characters_from_across_the_whole_pool(): void
    {
        // Guards against an off-by-one in the random index that would make
        // the first or last character of the pool unreachable.
        $token = TransRef::getHashedToken(5000);

        $this->assertStringContainsString('0', $token);
        $this->assertStringContainsString('Z', $token);
        $this->assertMatchesRegularExpression('/[0-9]/', $token);
        $this->assertMatchesRegularExpression('/[a-z]/', $token);
        $this->assertMatchesRegularExpression('/[A-Z]/', $token);
    }
}
