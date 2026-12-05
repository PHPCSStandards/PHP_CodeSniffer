<?php
/**
 * Unit test class for the SwitchDeclaration sniff.
 *
 * @author    Greg Sherwood <gsherwood@squiz.net>
 * @copyright 2006-2023 Squiz Pty Ltd (ABN 77 084 670 600)
 * @copyright 2023 PHPCSStandards and contributors
 * @license   https://github.com/PHPCSStandards/PHP_CodeSniffer/blob/HEAD/licence.txt BSD Licence
 */

namespace PHP_CodeSniffer\Standards\PSR2\Tests\ControlStructures;

use PHP_CodeSniffer\Tests\Standards\AbstractSniffTestCase;

/**
 * Unit test class for the SwitchDeclaration sniff.
 *
 * @covers \PHP_CodeSniffer\Standards\PSR2\Sniffs\ControlStructures\SwitchDeclarationSniff
 */
final class SwitchDeclarationUnitTest extends AbstractSniffTestCase
{


    /**
     * Returns the lines where errors should occur.
     *
     * The key of the array should represent the line number and the value
     * should represent the number of errors that should occur on that line.
     *
     * @param string $testFile The name of the file being tested.
     *
     * @return array<int, int>
     */
    public function getErrorList($testFile = '')
    {
        switch ($testFile) {
            case 'SwitchDeclarationUnitTest.1.inc':
                return [
                    10  => 1,
                    11  => 1,
                    14  => 1,
                    16  => 1,
                    20  => 1,
                    23  => 1,
                    29  => 1,
                    33  => 1,
                    37  => 2,
                    108 => 2,
                    109 => 1,
                    111 => 1,
                    113 => 2,
                    114 => 1,
                    128 => 1,
                    141 => 1,
                    172 => 1,
                    194 => 1,
                    224 => 1,
                    236 => 1,
                    260 => 1,
                    300 => 1,
                    311 => 1,
                    346 => 1,
                    350 => 1,
                    356 => 1,
                    362 => 1,
                    384 => 1,
                    528 => 1,
                    541 => 1,
                    558 => 1,
                    575 => 1,
                    615 => 1,
                    616 => 1,
                    617 => 1,
                    620 => 1,
                    622 => 1,
                    628 => 1,
                    631 => 1,
                    634 => 1,
                    637 => 1,
                    644 => 1,
                ];
            case 'SwitchDeclarationUnitTest.3.inc':
                return [
                    8 => 1,
                ];
            default:
                return [];
        }
    }


    /**
     * Returns the lines where warnings should occur.
     *
     * The key of the array should represent the line number and the value
     * should represent the number of warnings that should occur on that line.
     *
     * @return array<int, int>
     */
    public function getWarningList()
    {
        return [];
    }
}
