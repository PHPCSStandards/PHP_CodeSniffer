<?php
/**
 * Tests the tokenization of incomplete void typecast tokens during live coding.
 *
 * @copyright 2026 PHPCSStandards and contributors
 * @license   https://github.com/PHPCSStandards/PHP_CodeSniffer/blob/HEAD/licence.txt BSD Licence
 */

namespace PHP_CodeSniffer\Tests\Core\Tokenizers\PHP;

use PHP_CodeSniffer\Tests\Core\Tokenizers\AbstractTokenizerTestCase;
use PHP_CodeSniffer\Util\Tokens;

/**
 * Tests the tokenization of incomplete void typecast tokens during live coding.
 *
 * @covers PHP_CodeSniffer\Tokenizers\PHP::tokenize
 */
final class TypecastVoidParseError6Test extends AbstractTokenizerTestCase
{


    /**
     * Test that something between parentheses which may _look_ like a type cast, but isn't, tokenizes correctly.
     *
     * @return void
     */
    public function testNotATypeCast()
    {
        $expectedTokens = [
            [
                'type'    => 'T_OPEN_PARENTHESIS',
                'content' => '(',
            ],
            [
                'type'    => 'T_STRING',
                'content' => 'void',
            ],
            [
                'type'    => 'T_WHITESPACE',
                'content' => "\n",
            ],
        ];

        $tokens = $this->phpcsFile->getTokens();
        $target = $this->getTargetToken('/* testLiveCoding */', [T_OPEN_PARENTHESIS]);

        foreach ($expectedTokens as $nr => $tokenInfo) {
            $this->assertSame(
                constant($tokenInfo['type']),
                $tokens[$target]['code'],
                'Token tokenized as ' . Tokens::tokenName($tokens[$target]['code']) . ', not ' . $tokenInfo['type'] . ' (code)'
            );
            $this->assertSame(
                $tokenInfo['type'],
                $tokens[$target]['type'],
                'Token tokenized as ' . $tokens[$target]['type'] . ', not ' . $tokenInfo['type'] . ' (type)'
            );
            $this->assertSame(
                $tokenInfo['content'],
                $tokens[$target]['content'],
                'Content of token ' . ($nr + 1) . ' (' . $tokens[$target]['type'] . ') does not match expectations'
            );

            ++$target;
        }

        // Verify that we've checked up to the very end of the file.
        $this->assertArrayNotHasKey($target, $tokens, 'Tokens not checked until end of file. Please fix expectedTokens.');
    }
}
