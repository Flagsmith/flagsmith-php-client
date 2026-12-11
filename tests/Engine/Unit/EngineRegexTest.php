<?php

namespace FlagsmithTest\Engine\Unit;

use Flagsmith\Engine\Engine;
use Flagsmith\Engine\Utils\Types\Context\EvaluationContext;
use PHPUnit\Framework\TestCase;

class EngineRegexTest extends TestCase
{
    /** @return array<string, array{string, string, bool}> */
    public function regexCases(): array
    {
        return [
            'slash in url' => ['^https://example\.com', 'https://example.com/a', true],
            'slash in url, no match' => ['^https://example\.com', 'http://example.com/a', false],
            'slash in path' => ['^/api/v1', '/api/v1/users', true],
            'escaped slash' => ['a\/b', 'a/b', true],
            'escaped backslash before slash' => ['a\\\\/b', 'a\\/b', true],
            'no slash' => ['^\d+$', '123', true],
        ];
    }

    /** @dataProvider regexCases */
    public function testRegexConditionWithSlash(string $pattern, string $value, bool $expected): void
    {
        $context = EvaluationContext::fromJsonObject(json_decode(json_encode([
            'environment' => ['key' => 'key', 'name' => 'Environment'],
            'identity' => ['identifier' => 'user', 'key' => 'key_user', 'traits' => ['url' => $value]],
            'segments' => ['1' => [
                'key' => '1',
                'name' => 'segment',
                'rules' => [[
                    'type' => 'ALL',
                    'conditions' => [['operator' => 'REGEX', 'property' => 'url', 'value' => $pattern]],
                ]],
            ]],
        ])));

        $result = Engine::getEvaluationResult($context);

        $this->assertCount($expected ? 1 : 0, $result->segments);
    }
}
