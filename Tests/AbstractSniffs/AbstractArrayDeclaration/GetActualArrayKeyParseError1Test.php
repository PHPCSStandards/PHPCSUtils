<?php
/**
 * PHPCSUtils, utility functions and classes for PHP_CodeSniffer sniff developers.
 *
 * @package   PHPCSUtils
 * @copyright 2019-2020 PHPCSUtils Contributors
 * @license   https://opensource.org/licenses/LGPL-3.0 LGPL3
 * @link      https://github.com/PHPCSStandards/PHPCSUtils
 */

namespace PHPCSUtils\Tests\AbstractSniffs\AbstractArrayDeclaration;

use PHPCSUtils\Tests\AbstractSniffs\AbstractArrayDeclaration\ArrayDeclarationSniffTestDouble;
use PHPCSUtils\TestUtils\UtilityMethodTestCase;
use PHPCSUtils\Utils\Arrays;
use PHPCSUtils\Utils\PassedParameters;

/**
 * Tests for the \PHPCSUtils\AbstractSniffs\AbstractArrayDeclarationSniff::getActualArrayKey() method.
 *
 * @covers \PHPCSUtils\AbstractSniffs\AbstractArrayDeclarationSniff::getActualArrayKey
 *
 * @since 1.2.4
 */
final class GetActualArrayKeyParseError1Test extends UtilityMethodTestCase
{

    /**
     * Verify that the `getActualArrayKey()` method bows out for a specific type of parse error which
     * causes the (PHP + PHPCS) tokenizer to incorrectly merge two heredocs.
     *
     * @return void
     */
    public function testParseErrorUnclosedBraceCreatesTokenizerIssue()
    {
        $testObj         = new ArrayDeclarationSniffTestDouble();
        $testObj->tokens = self::$phpcsFile->getTokens();

        $stackPtr   = $this->getTargetToken(
            '/* testParseErrorUnclosedBraceCreatesTokenizerIssue */',
            [\T_ARRAY, \T_OPEN_SHORT_ARRAY]
        );
        $arrayItems = PassedParameters::getParameters(self::$phpcsFile, $stackPtr);

        $this->assertCount(1, $arrayItems);

        foreach ($arrayItems as $itemNr => $arrayItem) {
            $arrowPtr = Arrays::getDoubleArrowPtr(self::$phpcsFile, $arrayItem['start'], $arrayItem['end']);
            if ($arrowPtr !== false) {
                $result = $testObj->getActualArrayKey(self::$phpcsFile, $arrayItem['start'], ($arrowPtr - 1));
                $this->assertNull(
                    $result,
                    'Failed: actual key ' . \var_export($result, true) . ' is not void for item number ' . $itemNr
                );
            }
        }
    }
}
