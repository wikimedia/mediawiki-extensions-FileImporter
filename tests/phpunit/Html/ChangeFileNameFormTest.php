<?php
declare( strict_types = 1 );

namespace FileImporter\Tests\Html;

use FileImporter\Data\ImportPlan;
use FileImporter\Html\ChangeFileNameForm;
use MediaWiki\Language\MessageLocalizer;
use MediaWiki\Language\RawMessage;
use MediaWiki\Output\OutputPage;
use MediaWiki\SpecialPage\SpecialPage;
use MediaWiki\Title\Title;

/**
 * @covers \FileImporter\Html\ChangeFileNameForm
 * @covers \FileImporter\Html\ImportIdentityFormSnippet
 *
 * @license GPL-2.0-or-later
 * @author Addshore
 */
class ChangeFileNameFormTest extends \MediaWikiIntegrationTestCase {

	protected function setUp(): void {
		parent::setUp();
		OutputPage::setupOOUI();
	}

	private function getMockSpecialPage(): SpecialPage {
		$context = $this->createMock( MessageLocalizer::class );
		$context->method( 'msg' )
			->willReturn( new RawMessage( '' ) );

		$mock = $this->createNoOpMock( SpecialPage::class, [ 'getPageTitle', 'getContext' ] );
		$mock->method( 'getPageTitle' )
			->willReturn( Title::makeTitle( NS_MAIN, __METHOD__ ) );
		$mock->method( 'getContext' )
			->willReturn( $context );
		return $mock;
	}

	public static function provideTestTextDisplayedInInputBox() {
		return [
			[ 'Loo', 'Loo' ],
			[ 'Foooo/Barr', 'Foooo/Barr' ],
		];
	}

	/**
	 * @dataProvider provideTestTextDisplayedInInputBox
	 */
	public function testTextDisplayedInInputBox( string $fileName, string $expectedInputText ) {
		$importPlan = $this->createMock( ImportPlan::class );
		$importPlan->method( 'getFileName' )
			->willReturn( $fileName );

		$form = new ChangeFileNameForm( $this->getMockSpecialPage() );

		$this->assertMatchesRegularExpression(
			'/<form [^>]+>.*' .
				"<input [^>]+\bname='intendedFileName' value='" . preg_quote( $expectedInputText, '/' ) . "'[^>]+>.*" .
				'<input [^>]+\bvalue="\[\]" name="actionStats">' .
				'<input [^>]+\bvalue="\[\]" name="validationWarnings">/',
			$form->getHtml( $importPlan )
		);
	}

}
