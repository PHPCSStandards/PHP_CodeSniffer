<?php
/**
 * Tests for filename handling in the diff generation.
 *
 * @author    Juliette Reinders Folmer <phpcs_nospam@adviesenzo.nl>
 * @copyright 2026 PHPCSStandards and contributors
 * @license   https://github.com/PHPCSStandards/PHP_CodeSniffer/blob/HEAD/licence.txt BSD Licence
 */

namespace PHP_CodeSniffer\Tests\Core\Fixer;

use Exception;
use PHP_CodeSniffer\Ruleset;
use PHP_CodeSniffer\Runner;
use PHP_CodeSniffer\Tests\ConfigDouble;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * Tests for filename handling in the diff generation.
 *
 * Note: these tests are specifically about the Fixer::generateDiff() method and do not
 * test running the fixer itself, nor generating a diff based on a fixer run.
 *
 * @covers PHP_CodeSniffer\Fixer::generateDiff
 * @group  Windows
 */
final class GenerateDiffFilenameHandlingTest extends TestCase
{

    /**
     * Fixture (sub-)directory to use in this test.
     *
     * This directory should only contain the files involved in this test.
     *
     * @var string
     */
    const FIXTURE_DIR = '/Fixtures/GenerateDiffFilenameHandlingTest/';

    /**
     * Name of a file in the fixture subdirectory. We should not have access to its contents.
     *
     * @var string
     */
    const IGNORED_FILE = 'dragons.inc';

    /**
     * (Partial) Name of a maliciously crafted filename in the fixture subdirectory.
     *
     * Used to try and get access to the ignored file.
     *
     * @var string
     */
    const TARGET_FILE = '--from-file=';

    /**
     * Original working directory before running the test(s).
     *
     * @var string
     */
    private $originalWorkingDir;


    /**
     * Store current working directory.
     *
     * @before
     *
     * @return void
     */
    protected function prepareForTest()
    {
        if (PHP_CODESNIFFER_CBF === true) {
            $this->markTestSkipped('This test needs CS mode to run');
        }

        $cwd = getcwd();
        if ($cwd === false) {
            // Skip the test if we can't determine the cwd as that would invalidate the test.
            // A `false` return value is possible if any of the parent directories do not have the right permissions.
            $this->markTestSkipped('Can\'t determine current working directory.');
        }

        $this->originalWorkingDir = $cwd;

    }//end prepareForTest()


    /**
     * Ensure we leave the test environment as we found it.
     *
     * @after
     *
     * @return void
     *
     * @throws \Exception To reate a test error if we couldn't restore the original test environment.
     */
    protected function cleanUp()
    {
        if (getcwd() !== $this->originalWorkingDir) {
            if (chdir($this->originalWorkingDir) !== true) {
                throw new Exception('Failed to change the current working directory back to what it was before the test');
            }
        }

    }//end cleanUp()


    /**
     * Verify that a specially crafted malicious filename does not lead to access to _another_ file via the diff.
     *
     * The situation being simulated is very edge casey and unlikely to ever be able lead to an effective attack
     * in the real world. However, PHPCS should still prevent this (of course).
     *
     * Important:
     * - The `--from-file=... file MUST contain errors against PSR12.
     * - The `...` file MUST NOT contain any errors against PSR12.
     * - Both files must be in the same directory, which MUST be the current working directory.
     *
     * @return void
     */
    public function testGenerateDiffFilenameHandling()
    {
        $this->assertTrue(chdir(__DIR__.self::FIXTURE_DIR), 'Failed to change the working directory to the fixture directory');

        $expected  = '--- '.self::TARGET_FILE.self::IGNORED_FILE.PHP_EOL;
        $expected .= '+++ PHP_CodeSniffer'.PHP_EOL;
        $expected .= '@@ -1 +1,3 @@'.PHP_EOL;
        $expected .= '-<?php '."\t".'$var = "No dragons here";'.PHP_EOL;
        $expected .= '\ No newline at end of file'.PHP_EOL;
        $expected .= '+<?php'.PHP_EOL;
        $expected .= '+'.PHP_EOL;
        $expected .= '+$var = "No dragons here";'.PHP_EOL;
        $expected .= PHP_EOL;

        $this->expectOutputString($expected);

        $args = [
            '--standard=PSR12',
            '--basepath='.__DIR__.self::FIXTURE_DIR,
            '--report=Diff',
            '--report-width=80',
            '--ignore=/'.self::IGNORED_FILE,
            '.',
        ];
        $this->generateReport($args);

    }//end testGenerateDiffFilenameHandling()


    /**
     * Helper function to run PHPCS and create the report with the provided CLI arguments.
     *
     * @param array<string> $args CLI arguments to pass to the PHPCS run.
     *
     * @return void
     */
    private function generateReport($args)
    {
        $runner          = new Runner();
        $runner->config  = new ConfigDouble($args);
        $runner->ruleset = new Ruleset($runner->config);

        $reflMethod = new ReflectionMethod($runner, 'run');
        (PHP_VERSION_ID < 80100) && $reflMethod->setAccessible(true);
        $reflMethod->invoke($runner);

        $result = ($runner->reporter->totalErrors + $runner->reporter->totalWarnings);
        $this->assertGreaterThan(0, $result, 'File scanned did not contain any errors. Report code would not be triggered');

        $runner->reporter->printReports();

    }//end generateReport()


}//end class
