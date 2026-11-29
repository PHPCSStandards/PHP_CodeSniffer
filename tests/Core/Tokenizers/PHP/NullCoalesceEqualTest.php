<?php
/**
 * Tests the backfill for the PHP >= 7.4 null coalesce equal operator.
 *
 * @copyright 2026 PHPCSStandards and contributors
 * @license   https://github.com/PHPCSStandards/PHP_CodeSniffer/blob/HEAD/licence.txt BSD Licence
 */

namespace PHP_CodeSniffer\Tests\Core\Tokenizers\PHP;

use PHP_CodeSniffer\Tests\Core\Tokenizers\AbstractTokenizerTestCase;
use PHP_CodeSniffer\Util\Tokens;

/**
 * Tests the backfill for the PHP >= 7.4 null coalesce equal operator.
 *
 * @covers PHP_CodeSniffer\Tokenizers\PHP::tokenize
 */
final class NullCoalesceEqualTest extends AbstractTokenizerTestCase
{

    /**
     * Tokens to search for.
     *
     * @var array<int|string>
     */
    private const TARGET_TOKENS = [
        T_COALESCE,
        T_COALESCE_EQUAL,
    ];


    /**
     * Test that a null coalesce operator is still tokenized as such.
     *
     * @param string $testMarker    The comment which prefaces the target token in the test file.
     * @param bool   $testEqualSign Whether to test for the next non-empty token being tokenized
     *                              as an object operator.
     *
     * @dataProvider dataNullCoalesce
     *
     * @return void
     */
    public function testNullCoalesce($testMarker, $testEqualSign = false)
    {
        $tokens   = $this->phpcsFile->getTokens();
        $operator = $this->getTargetToken($testMarker, self::TARGET_TOKENS);

        $this->assertSame(T_COALESCE, $tokens[$operator]['code'], 'Failed asserting code is null coalesce operator');
        $this->assertSame('T_COALESCE', $tokens[$operator]['type'], 'Failed asserting type is null coalesce operator');

        if ($testEqualSign === true) {
            $next = $this->phpcsFile->findNext(Tokens::EMPTY_TOKENS, ($operator + 1), null, true);
            $this->assertSame(T_EQUAL, $tokens[$next]['code'], 'Failed asserting code is equal sign');
            $this->assertSame('T_EQUAL', $tokens[$next]['type'], 'Failed asserting type is equal sign');
        }
    }


    /**
     * Data provider.
     *
     * @return array<string, array<string, string|bool>>
     */
    public static function dataNullCoalesce()
    {
        return [
            'null coalesce operator'                          => [
                'testMarker' => '/* testNullCoalesceOperator */',
            ],
            'whitespace between null coalesce and equal sign' => [
                'testMarker'    => '/* testParseErrorWhitespaceNotAllowed */',
                'testEqualSign' => true,
            ],
            'comment between null coalesce and equal sign'    => [
                'testMarker'    => '/* testParseErrorCommentNotAllowed */',
                'testEqualSign' => true,
            ],
            'parse error/live coding'                         => [
                'testMarker' => '/* testLiveCoding */',
            ],
        ];
    }


    /**
     * Test that a null coalesce assignment operator is tokenized as such.
     *
     * @return void
     */
    public function testNullCoalesceEquals()
    {
        $tokens = $this->phpcsFile->getTokens();

        $operator = $this->getTargetToken('/* testNullCoalesceEqualOperator */', self::TARGET_TOKENS);
        $this->assertSame(T_COALESCE_EQUAL, $tokens[$operator]['code'], 'Failed asserting code is null coalesce equal');
        $this->assertSame('T_COALESCE_EQUAL', $tokens[$operator]['type'], 'Failed asserting type is null coalesce equal');
    }
}
