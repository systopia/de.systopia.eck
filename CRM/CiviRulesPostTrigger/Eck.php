<?php

declare(strict_types = 1);

// phpcs:disable PSR1.Files.SideEffects
if (!class_exists('CRM_Civirules_Trigger_Post')) {
  // Class depends on CiviRules
  return;
}
// phpcs:enable

class CRM_CiviRulesPostTrigger_Eck extends CRM_Civirules_Trigger_Post {

  /**
   * Returns an array of entities on which the trigger reacts
   *
   * @return CRM_Civirules_TriggerData_EntityDefinition
   */
  protected function reactOnEntity() {
    return new CRM_Civirules_TriggerData_EntityDefinition(
      $this->objectName, $this->objectName, $this->getDaoClassName(), $this->objectName
    );
  }

  public function alterTriggerData(CRM_Civirules_TriggerData_TriggerData &$triggerData): void {
    $entity = $triggerData->getEntity();
    if ($entity !== NULL) {
      $entityData = $triggerData->getEntityData($entity);
      $triggerData->setContactId($entityData['modified_id'] ?? $entityData['created_id']);
    }
    parent::alterTriggerData($triggerData);
  }

  public function getExtraDataInputUrl($ruleId): string {
    return $this->getFormattedExtraDataInputUrl('civicrm/civirule/form/trigger/post', $ruleId);
  }

  /**
   * Get various types of help text for the trigger:
   *   - triggerDescription: When choosing from a list of triggers, explains what the trigger does.
   *   - triggerDescriptionWithParams: When a trigger has been configured for a rule provides a
   *       user friendly description of the trigger and params (see $this->getTriggerDescription())
   *   - triggerParamsHelp (default): If the trigger has configurable params, show this help text when configuring
   * @param string $context
   *
   * @return string
   */
  public function getHelpText(string $context = 'triggerParamsHelp'): string {
    return parent::getHelpText($context);
  }

  /**
   * @param $op
   * @param $objectName
   * @param $objectId
   * @param $objectRef
   * @param $eventID
   *
   * @return void
   */
  public function triggerTrigger($op, $objectName, $objectId, $objectRef, $eventID) {
    // Check if this trigger is enabled for this op
    if (!str_contains($this->triggerParams['trigger_op'] ?? '', $op)) {
      return;
    }

    parent::triggerTrigger($op, $objectName, $objectId, $objectRef, $eventID);
  }

}
