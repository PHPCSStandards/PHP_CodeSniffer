<?php
/**
 * Tests support for the PHP 8.5 pipe operator.
 *
 * @copyright 2026 PHPCSStandards and contributors
 * @license   https://github.com/PHPCSStandards/PHP_CodeSniffer/blob/HEAD/licence.txt BSD Licence
 */

namespace PHP_CodeSniffer\Tests\Core\Tokenizers\PHP;

use PHP_CodeSniffer\Tests\Core\Tokenizers\AbstractTokenizerTestCase;
use PHP_CodeSniffer\Util\Tokens;

/**
 * Tests support for the PHP 8.5 pipe operator.
 *
 * @covers PHP_CodeSniffer\Tokenizers\PHP::tokenize
 */
final class PipeOperatorTest extends AbstractTokenizerTestCase
{

    /**
     * Tokens to search for.
     *
     * @var array<int|string>
     */
    private const TARGET_TOKENS = [
        T_PIPE,
        T_BITWISE_OR,
    ];


    /**
     * Test that a pipe operator is tokenized as such.
     *
     * @param string $testMarker The comment which prefaces the target token in the test file.
     *
     * @dataProvider dataPipeOperator
     *
     * @return void
     */
    public function testPipeOperator($testMarker)
    {
        $tokens = $this->phpcsFile->getTokens();

        $operator = $this->getTargetToken($testMarker, self::TARGET_TOKENS);
        $this->assertSame(T_PIPE, $tokens[$operator]['code'], 'Failed asserting code is pipe operator');
        $this->assertSame('T_PIPE', $tokens[$operator]['type'], 'Failed asserting type is pipe operator');
    }


    /**
     * Data provider.
     *
     * @return array<string, array<string>>
     */
    public static function dataPipeOperator()
    {
        return [
            'pipe operator 1' => ['/* testPipe1 */'],
            'pipe operator 2' => ['/* testPipe2 */'],
        ];
    }


    /**
     * Test that a T_BITWISE_OR not directly followed by T_GREATER_THAN is tokenized as T_BITWISE_OR.
     *
     * @param string $testMarker      The comment which prefaces the target token in the test file.
     * @param bool   $testGreaterThan Whether to test for the next non-empty token being tokenized
     *                                as T_GREATER_THAN token.
     *
     * @dataProvider dataNotPipeOperator
     *
     * @return void
     */
    public function testNotPipeOperator($testMarker, $testGreaterThan = false)
    {
        $tokens = $this->phpcsFile->getTokens();

        $operator = $this->getTargetToken($testMarker, self::TARGET_TOKENS);
        $this->assertSame(T_BITWISE_OR, $tokens[$operator]['code'], 'Failed asserting code is bitwise or');
        $this->assertSame('T_BITWISE_OR', $tokens[$operator]['type'], 'Failed asserting type is bitwise or');

        if ($testGreaterThan === true) {
            $next = $this->phpcsFile->findNext(Tokens::EMPTY_TOKENS, ($operator + 1), null, true);
            $this->assertSame(T_GREATER_THAN, $tokens[$next]['code'], 'Failed asserting code is greater than operator');
            $this->assertSame('T_GREATER_THAN', $tokens[$next]['type'], 'Failed asserting type is greater than operator');
        }
    }


    /**
     * Data provider.
     *
     * @return array<string, array<string, string|bool>>
     */
    public static function dataNotPipeOperator()
    {
        return [
            'whitespace between | and >' => [
                'testMarker'      => '/* testParseErrorWhitespaceNotAllowed */',
                'testGreaterThan' => true,
            ],
            'comment between | and >'    => [
                'testMarker'      => '/* testParseErrorCommentNotAllowed */',
                'testGreaterThan' => true,
            ],
            'parse error/live coding'    => [
                'testMarker' => '/* testLiveCoding */',
            ],
        ];
    }
}
