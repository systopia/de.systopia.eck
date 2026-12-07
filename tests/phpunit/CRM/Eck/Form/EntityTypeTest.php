<?php

declare(strict_types = 1);

namespace CRM\Eck\Form;

use Civi\Api4\EckEntityType;
use Civi\Test;
use Civi\Test\CiviEnvBuilder;
use Civi\Test\FormTrait;
use Civi\Test\FormWrapper;
use Civi\Test\HeadlessInterface;
use Civi\Test\TransactionalInterface;
use PHPUnit\Framework\TestCase;

/**
 * @group headless
 */
class EntityTypeTest extends TestCase implements HeadlessInterface, TransactionalInterface {

  use FormTrait;

  public function setUpHeadless(): CiviEnvBuilder {
    return Test::headless()
      ->installMe(__DIR__)
      ->apply();
  }

  public function tearDown(): void {
    EckEntityType::delete(FALSE)
      ->addWhere('id', '>', 0)
      ->execute();
    parent::tearDown();
  }

  /**
   * @covers \CRM_Eck_Form_EntityType::buildQuickForm
   */
  public function testBuildQuickFormAdd(): void {
    $form = $this->getTestForm('CRM_Eck_Form_EntityType', [], ['action' => 'add'])
      ->processForm(FormWrapper::BUILT);

    $elementNames = $form->getTemplateVariable('elementNames');
    self::assertSame(['label', 'name', 'icon', 'in_recent'], $elementNames);
    self::assertSame([], $form->getTemplateVariable('entityType'));
  }

  /**
   * @covers \CRM_Eck_Form_EntityType::buildQuickForm
   */
  public function testBuildQuickFormUpdate(): void {
    EckEntityType::create(FALSE)
      ->addValue('label', 'Test Form Type')
      ->execute();

    $form = $this->getTestForm('CRM_Eck_Form_EntityType', [], [
      'action' => 'update',
      'type' => 'Test_Form_Type',
    ])->processForm(FormWrapper::BUILT);

    $elementNames = $form->getTemplateVariable('elementNames');
    self::assertSame(['label', 'name', 'icon', 'in_recent', 'has_subtypes'], $elementNames);

    $subtypeDisplay = $form->getTemplateVariable('subtypeDisplay');
    self::assertIsString($subtypeDisplay);
    self::assertStringContainsString('ECK_Subtypes', $subtypeDisplay);
    self::assertStringContainsString('Test_Form_Type', $subtypeDisplay);

    $groupDisplay = $form->getTemplateVariable('groupDisplay');
    self::assertIsString($groupDisplay);
    self::assertStringContainsString('ECK_Custom_Groups', $groupDisplay);
    self::assertStringContainsString('Eck_Test_Form_Type', $groupDisplay);
  }

}
