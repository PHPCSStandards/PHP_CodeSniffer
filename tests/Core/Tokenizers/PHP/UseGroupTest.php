<?php
/**
 * Tests the tokenization of group use statements, including unclosed group use parse errors.
 *
 * @copyright 2026 PHPCSStandards and contributors
 * @license   https://github.com/PHPCSStandards/PHP_CodeSniffer/blob/HEAD/licence.txt BSD Licence
 */

namespace PHP_CodeSniffer\Tests\Core\Tokenizers\PHP;

use PHP_CodeSniffer\Files\DummyFile;
use PHP_CodeSniffer\Ruleset;
use PHP_CodeSniffer\Tests\ConfigDouble;
use PHP_CodeSniffer\Tests\Core\Tokenizers\AbstractTokenizerTestCase;
use PHP_CodeSniffer\Util\Tokens;

/**
 * Tests the tokenization of group use statements, including unclosed group use parse errors.
 *
 * @covers PHP_CodeSniffer\Tokenizers\PHP::tokenize
 * @covers PHP_CodeSniffer\Tokenizers\PHP::isValidUseGroupToken
 */
final class UseGroupTest extends AbstractTokenizerTestCase
{


    /**
     * Test that a valid group use statement is tokenized correctly.
     *
     * @return void
     */
    public function testValidGroupUse()
    {
        $tokens = $this->phpcsFile->getTokens();

        $opener = $this->getTargetToken('/* testValidGroupUse */', [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code'], 'Opener is not T_OPEN_USE_GROUP');

        $closer = $this->getTargetToken('/* testValidGroupUse */', [T_CLOSE_USE_GROUP, T_CLOSE_CURLY_BRACKET]);
        $this->assertSame(T_CLOSE_USE_GROUP, $tokens[$closer]['code'], 'Closer is not T_CLOSE_USE_GROUP');

        // Verify all `function` and `const` keywords inside the valid use group are tokenized as T_STRING.
        $functionCount = 0;
        $constCount    = 0;
        for ($i = ($opener + 1); $i < $closer; $i++) {
            $this->assertNotSame(
                T_FUNCTION,
                $tokens[$i]['code'],
                'Unexpected T_FUNCTION inside valid group use at token ' . $i
            );
            $this->assertNotSame(
                T_CONST,
                $tokens[$i]['code'],
                'Unexpected T_CONST inside valid group use at token ' . $i
            );

            if ($tokens[$i]['code'] === T_STRING) {
                if ($tokens[$i]['content'] === 'function') {
                    $functionCount++;
                } elseif ($tokens[$i]['content'] === 'const') {
                    $constCount++;
                }
            }
        }

        $this->assertSame(5, $functionCount, 'Expected 5 `function` modifiers tokenized as T_STRING');
        $this->assertSame(9, $constCount, 'Expected 9 `const` modifiers tokenized as T_STRING');
    }


    /**
     * Test valid group use statements ending immediately after a function or const import without trailing comma.
     *
     * @param string $testMarker The comment prefacing the target token.
     * @param string $keyword    The expected modifier keyword (`function` or `const`).
     *
     * @dataProvider dataValidGroupUseNoTrailingComma
     *
     * @return void
     */
    public function testValidGroupUseNoTrailingComma(string $testMarker, string $keyword)
    {
        $tokens = $this->phpcsFile->getTokens();

        $opener = $this->getTargetToken($testMarker, [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $modifier = $this->getTargetToken($testMarker, [T_FUNCTION, T_CONST, T_STRING], $keyword);
        $this->assertSame(T_STRING, $tokens[$modifier]['code']);

        $closer = $this->getTargetToken($testMarker, [T_CLOSE_USE_GROUP, T_CLOSE_CURLY_BRACKET]);
        $this->assertSame(T_CLOSE_USE_GROUP, $tokens[$closer]['code']);
    }


    /**
     * Data provider.
     *
     * @see testValidGroupUseNoTrailingComma()
     *
     * @return array<string, array<string, string>>
     */
    public static function dataValidGroupUseNoTrailingComma()
    {
        return [
            'function without trailing comma' => [
                'testMarker' => '/* testValidGroupUseFunctionNoTrailingComma */',
                'keyword'    => 'function',
            ],
            'const without trailing comma'    => [
                'testMarker' => '/* testValidGroupUseConstNoTrailingComma */',
                'keyword'    => 'const',
            ],
        ];
    }


    /**
     * Test valid `use function` and `use const` group use statements.
     *
     * @param string $testMarker The comment prefacing the target token.
     *
     * @dataProvider dataValidGroupUseWithModifier
     *
     * @return void
     */
    public function testValidGroupUseWithModifier(string $testMarker)
    {
        $tokens = $this->phpcsFile->getTokens();

        $opener = $this->getTargetToken($testMarker, [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $closer = $this->getTargetToken($testMarker, [T_CLOSE_USE_GROUP, T_CLOSE_CURLY_BRACKET]);
        $this->assertSame(T_CLOSE_USE_GROUP, $tokens[$closer]['code']);
    }


    /**
     * Data provider.
     *
     * @see testValidGroupUseWithModifier()
     *
     * @return array<string, array<string, string>>
     */
    public static function dataValidGroupUseWithModifier()
    {
        return [
            'use function' => [
                'testMarker' => '/* testValidGroupUseWithFunctionModifier */',
            ],
            'use const'    => [
                'testMarker' => '/* testValidGroupUseWithConstModifier */',
            ],
        ];
    }


    /**
     * Test that a valid group use statement with CRLF comments and no indentation preserves use group state.
     *
     * @return void
     */
    public function testValidGroupUseWithCrlfComments()
    {
        $config  = new ConfigDouble();
        $ruleset = new Ruleset($config);

        $content   = "<?php\r\nuse Vendor\\Package\\{\r\n// comment\r\nfunction funcAfterCrlf,\r\n};\r\n";
        $phpcsFile = new DummyFile($content, $ruleset, $config);
        $phpcsFile->parse();

        $tokens = $phpcsFile->getTokens();

        $opener = $phpcsFile->findNext([T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET], 0);
        $this->assertIsInt($opener);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $modifier = $phpcsFile->findNext([T_FUNCTION, T_STRING], ($opener + 1), null, false, 'function');
        $this->assertIsInt($modifier);
        $this->assertSame(T_STRING, $tokens[$modifier]['code']);

        $closer = $phpcsFile->findNext([T_CLOSE_USE_GROUP, T_CLOSE_CURLY_BRACKET], ($opener + 1));
        $this->assertIsInt($closer);
        $this->assertSame(T_CLOSE_USE_GROUP, $tokens[$closer]['code']);
    }


    /**
     * Test that an unclosed group use statement followed by a class does not corrupt tokenization of the class.
     *
     * @return void
     */
    public function testUnclosedFollowedByClass()
    {
        $tokens = $this->phpcsFile->getTokens();

        $opener = $this->getTargetToken('/* testUnclosedFollowedByClass */', [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $class = $this->getTargetToken('/* testUnclosedFollowedByClass */', T_CLASS);
        $this->assertArrayHasKey('scope_opener', $tokens[$class], 'Class is missing scope_opener');
        $this->assertArrayHasKey('scope_closer', $tokens[$class], 'Class is missing scope_closer');

        $function = $this->getTargetToken('/* testUnclosedFollowedByClass */', [T_FUNCTION, T_STRING], 'function');
        $this->assertSame(T_FUNCTION, $tokens[$function]['code'], 'Method function keyword should be T_FUNCTION');
        $this->assertArrayHasKey('scope_opener', $tokens[$function], 'Method is missing scope_opener');
        $this->assertArrayHasKey('scope_closer', $tokens[$function], 'Method is missing scope_closer');

        $methodCloser = $tokens[$function]['scope_closer'];
        $this->assertSame(T_CLOSE_CURLY_BRACKET, $tokens[$methodCloser]['code'], 'Method closer should be T_CLOSE_CURLY_BRACKET');

        $classCloser = $tokens[$class]['scope_closer'];
        $this->assertSame(T_CLOSE_CURLY_BRACKET, $tokens[$classCloser]['code'], 'Class closer should be T_CLOSE_CURLY_BRACKET');
    }


    /**
     * Test that an unclosed group use statement followed by a function declaration does not corrupt it.
     *
     * @param string $testMarker The comment prefacing the target token.
     *
     * @dataProvider dataUnclosedFollowedByFunction
     *
     * @return void
     */
    public function testUnclosedFollowedByFunction(string $testMarker)
    {
        $tokens = $this->phpcsFile->getTokens();

        $opener = $this->getTargetToken($testMarker, [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $function = $this->getTargetToken($testMarker, [T_FUNCTION, T_STRING], 'function');
        $this->assertSame(
            T_FUNCTION,
            $tokens[$function]['code'],
            'Token tokenized as ' . Tokens::tokenName($tokens[$function]['code']) . ', not T_FUNCTION'
        );
        $this->assertArrayHasKey('scope_opener', $tokens[$function], 'Function is missing scope_opener');
        $this->assertArrayHasKey('scope_closer', $tokens[$function], 'Function is missing scope_closer');

        $closer = $tokens[$function]['scope_closer'];
        $this->assertSame(
            T_CLOSE_CURLY_BRACKET,
            $tokens[$closer]['code'],
            'Function closer tokenized as ' . Tokens::tokenName($tokens[$closer]['code']) . ', not T_CLOSE_CURLY_BRACKET'
        );
    }


    /**
     * Data provider.
     *
     * @see testUnclosedFollowedByFunction()
     *
     * @return array<string, array<string, string>>
     */
    public static function dataUnclosedFollowedByFunction()
    {
        return [
            'semicolon'               => [
                'testMarker' => '/* testUnclosedFollowedBySemicolon */',
            ],
            'close tag'               => [
                'testMarker' => '/* testUnclosedFollowedByCloseTag */',
            ],
            'function without comma'  => [
                'testMarker' => '/* testUnclosedFollowedByFunctionNoComma */',
            ],
            'function after comma'    => [
                'testMarker' => '/* testUnclosedFollowedByFunctionAfterComma */',
            ],
            'function by ref'         => [
                'testMarker' => '/* testUnclosedFollowedByFunctionByRefAfterComma */',
            ],
            'attribute then function' => [
                'testMarker' => '/* testUnclosedFollowedByAttribute */',
            ],
        ];
    }


    /**
     * Test that an unclosed group use statement followed by a closure does not corrupt it.
     *
     * @covers PHP_CodeSniffer\Tokenizers\PHP::processAdditional
     *
     * @return void
     */
    public function testUnclosedFollowedByClosureAfterComma()
    {
        $tokens = $this->phpcsFile->getTokens();

        $closure = $this->getTargetToken('/* testUnclosedFollowedByClosureAfterComma */', [T_CLOSURE, T_FUNCTION, T_STRING], 'function');
        $this->assertSame(T_CLOSURE, $tokens[$closure]['code'], 'Closure should be tokenized as T_CLOSURE');
        $this->assertArrayHasKey('scope_closer', $tokens[$closure]);
        $this->assertSame(T_CLOSE_CURLY_BRACKET, $tokens[$tokens[$closure]['scope_closer']]['code']);
    }


    /**
     * Test that an unclosed group use statement followed by a const declaration does not corrupt it.
     *
     * @param string $testMarker The comment prefacing the target token.
     *
     * @dataProvider dataUnclosedFollowedByConst
     *
     * @return void
     */
    public function testUnclosedFollowedByConst(string $testMarker)
    {
        $tokens = $this->phpcsFile->getTokens();

        $opener = $this->getTargetToken($testMarker, [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $const = $this->getTargetToken($testMarker, [T_CONST, T_STRING], 'const');
        $this->assertSame(T_CONST, $tokens[$const]['code'], 'Const keyword should be tokenized as T_CONST');
    }


    /**
     * Data provider.
     *
     * @see testUnclosedFollowedByConst()
     *
     * @return array<string, array<string, string>>
     */
    public static function dataUnclosedFollowedByConst()
    {
        return [
            'const without comma' => [
                'testMarker' => '/* testUnclosedFollowedByConstNoComma */',
            ],
            'const after comma'   => [
                'testMarker' => '/* testUnclosedFollowedByConstAfterComma */',
            ],
        ];
    }


    /**
     * Test that a `const` import inside an unclosed group use does not leak `$insideConstDeclaration` into subsequent code.
     *
     * @return void
     */
    public function testUnclosedWithConstFollowedByFunctionWithReturn()
    {
        $tokens = $this->phpcsFile->getTokens();

        $const = $this->getTargetToken('/* testUnclosedWithConstFollowedByFunctionWithReturn */', [T_CONST, T_STRING], 'const');
        $this->assertSame(T_STRING, $tokens[$const]['code'], 'Inline group use const modifier should be T_STRING');

        $function = $this->getTargetToken('/* testUnclosedWithConstFollowedByFunctionWithReturn */', [T_FUNCTION, T_STRING], 'function');
        $this->assertSame(T_FUNCTION, $tokens[$function]['code']);
        $this->assertArrayHasKey('scope_closer', $tokens[$function]);
        $this->assertSame(T_CLOSE_CURLY_BRACKET, $tokens[$tokens[$function]['scope_closer']]['code']);

        $return = $this->getTargetToken('/* testUnclosedWithConstFollowedByFunctionWithReturn */', [T_RETURN, T_STRING], 'return');
        $this->assertSame(T_RETURN, $tokens[$return]['code'], 'Return keyword after unclosed const group use should remain T_RETURN');
    }


    /**
     * Test that an unclosed group use statement followed by an enum does not corrupt it.
     *
     * @return void
     */
    public function testUnclosedFollowedByEnum()
    {
        $tokens = $this->phpcsFile->getTokens();

        $opener = $this->getTargetToken('/* testUnclosedFollowedByEnum */', [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$opener]['code']);

        $enum = $this->getTargetToken('/* testUnclosedFollowedByEnum */', [T_ENUM, T_STRING], 'enum');
        $this->assertSame(T_ENUM, $tokens[$enum]['code']);
        $this->assertArrayHasKey('scope_opener', $tokens[$enum]);
        $this->assertArrayHasKey('scope_closer', $tokens[$enum]);
        $this->assertSame(T_CLOSE_CURLY_BRACKET, $tokens[$tokens[$enum]['scope_closer']]['code']);

        $function = $this->getTargetToken('/* testUnclosedFollowedByEnum */', [T_FUNCTION, T_STRING], 'function');
        $this->assertSame(T_FUNCTION, $tokens[$function]['code']);
        $this->assertArrayHasKey('scope_opener', $tokens[$function]);
        $this->assertArrayHasKey('scope_closer', $tokens[$function]);
        $this->assertSame(T_CLOSE_CURLY_BRACKET, $tokens[$tokens[$function]['scope_closer']]['code']);
    }


    /**
     * Test that an unclosed group use statement followed by a valid group use statement tokenizes the second group use properly.
     *
     * @return void
     */
    public function testUnclosedFollowedByValidGroupUse()
    {
        $tokens = $this->phpcsFile->getTokens();

        $firstOpener = $this->getTargetToken('/* testUnclosedFollowedByValidGroupUse */', [T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET]);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$firstOpener]['code']);

        $end = $this->phpcsFile->findNext(T_SEMICOLON, ($firstOpener + 1));
        $this->assertIsInt($end);

        $secondUse = $this->phpcsFile->findNext(T_USE, ($firstOpener + 1), $end);
        $this->assertIsInt($secondUse);

        $secondOpener = $this->phpcsFile->findNext([T_OPEN_USE_GROUP, T_OPEN_CURLY_BRACKET], ($secondUse + 1), $end);
        $this->assertIsInt($secondOpener);
        $this->assertSame(T_OPEN_USE_GROUP, $tokens[$secondOpener]['code']);

        $funcKeyword = $this->phpcsFile->findNext([T_FUNCTION, T_STRING], ($secondOpener + 1), $end, false, 'function');
        $this->assertIsInt($funcKeyword);
        $this->assertSame(T_STRING, $tokens[$funcKeyword]['code']);

        $secondCloser = $this->phpcsFile->findNext([T_CLOSE_USE_GROUP, T_CLOSE_CURLY_BRACKET], ($secondOpener + 1), $end);
        $this->assertIsInt($secondCloser);
        $this->assertSame(T_CLOSE_USE_GROUP, $tokens[$secondCloser]['code']);
    }
}
