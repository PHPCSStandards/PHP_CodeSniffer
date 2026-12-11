<?php
/**
 * Tests the tokenization of an unclosed group use statement during live coding at end of file.
 *
 * @copyright 2026 PHPCSStandards and contributors
 * @license   https://github.com/PHPCSStandards/PHP_CodeSniffer/blob/HEAD/licence.txt BSD Licence
 */

namespace PHP_CodeSniffer\Tests\Core\Tokenizers\PHP;

use PHP_CodeSniffer\Files\DummyFile;
use PHP_CodeSniffer\Ruleset;
use PHP_CodeSniffer\Tests\ConfigDouble;
use PHP_CodeSniffer\Tests\Core\Tokenizers\AbstractTokenizerTestCase;

/**
 * Tests the tokenization of an unclosed group use statement during live coding at end of file.
 *
 * @covers PHP_CodeSniffer\Tokenizers\PHP::tokenize
 * @covers PHP_CodeSniffer\Tokenizers\PHP::isValidUseGroupToken
 */
final class UseGroupParseErrorTest extends AbstractTokenizerTestCase
{


    /**
     * Verify that an unclosed group use statement at end of file still tokenizes its opener and function keyword cleanly.
     *
     * @return void
     */
    public function testLiveCodingAtEndOfFile()
    {
        $tokens = $this->phpcsFile->getTokens();

        $opener = $this->getTargetToken('/* testLiveCoding */', [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $function = $this->getTargetToken('/* testLiveCoding */', [T_FUNCTION, T_STRING], 'function');
        $this->assertSame(T_STRING, $tokens[$function]['code']);
    }


    /**
     * Verify that live coding ending immediately after the `function` modifier inside a group use tokenizes cleanly.
     *
     * @return void
     */
    public function testLiveCodingImmediatelyAfterFunctionModifier()
    {
        $config  = new ConfigDouble();
        $ruleset = new Ruleset($config);

        $content   = "<?php\nuse Vendor\\Package\\{\n    function";
        $phpcsFile = new DummyFile($content, $ruleset, $config);
        $phpcsFile->parse();

        $tokens = $phpcsFile->getTokens();

        $opener = $phpcsFile->findNext([T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET], 0);
        $this->assertIsInt($opener);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $function = $phpcsFile->findNext([T_FUNCTION, T_STRING], ($opener + 1), null, false, 'function');
        $this->assertIsInt($function);
        $this->assertSame(T_STRING, $tokens[$function]['code']);
    }
}
