<?php
class GreaterMageClassAttributeBuilder extends ClassAttributeBuilder {

    private const ESP_URL = 'http://www.bobsenk.com/rpg/rules/spbk/mu2.php#ESP';
    private const LEVITATE_URL = 'http://www.bobsenk.com/rpg/rules/spbk/mu2.php#Levitate';

    public function init() {
        $character_level = $this->getAccountClassSummary()->getClassLevel();
        $class_attribute_set = $this->getClassAttributeSet();

        if ($character_level >= 1) {
            $class_attribute_set->addClassAttribute('Gain a new language: Druidic Cant');
            $class_attribute_set->addClassAttributeWithFrequency('<a style="color: dodgerblue;" href="' . GreaterMageClassAttributeBuilder::ESP_URL . '" target="_blank">ESP</a> Cost : 1 Spell point', '1 Turn');
            $class_attribute_set->addClassAttributeWithFrequency('<a style="color: dodgerblue;" href="' . GreaterMageClassAttributeBuilder::LEVITATE_URL . '" target="_blank">Levitate</a> Cost : 1 Spell point', '1 Turn');
        }
    }
}
?>