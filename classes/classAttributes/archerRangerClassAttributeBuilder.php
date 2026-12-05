<?php

class ArcherRangerClassAttributeBuilder extends ClassAttributeBuilder {

    public function init() {
        $character_level = $this->getAccountClassSummary()->getClassLevel();
        $class_attribute_set = $this->getClassAttributeSet();
        
        if ($character_level >= 1) {
            $class_attribute_set->addClassAttributeWithTotal('Additional points of damage when fighting "giant class" creatures<br><strong>Giant class</strong>: bugbear, cyclopskin, dune stalker, ettin, flind, giant, gibberling, gnoll, goblin, grimlock, hobgoblin, kobold, meazel, norker, ogre, ogre mage, ogrillon, orc, quaggoth, tasloi, troll, xvart', $character_level);

            $class_attribute_set->addClassAttribute('Surprise opponents 50% of the time (d6, score 1 through 3)');

            $tracking_pct_total = 10 + ($character_level * 10);  // UA page 21
            if ($tracking_pct_total > 110) {
                $tracking_pct_total = 110;
            }
            $tracking_pct_total = sprintf("%d%%", $tracking_pct_total);
            $class_attribute_set->addClassAttributeWithTotal('Base Outdoor Tracking', $tracking_pct_total);
        }

        if ($character_level >= 8) {
            $class_attribute_set->addClassAttribute('Can craft arrows that can be magicked to become Arrows of Slaying');
        }
    }
}
?>