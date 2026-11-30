<?php
require_once __DIR__ . '/../characterDetails.php';
require_once __DIR__ . '/../playerCharacterSkillSet.php';
require_once __DIR__ . '/../playerCharacterWeapon.php';
require_once __DIR__ . '/../attributeMetadata.php';
require_once __DIR__ . '/../rollModifier/rmFactor.php';
require_once __DIR__ . '/../rollModifier/rmCategory.php';

require_once __DIR__ . '/../../dbio/constants/characterClasses.php';
require_once __DIR__ . '/../../dbio/constants/skills.php';

require_once 'thiefAcrobatAbilityBaseRmCollectionCalculator.php';

class ThiefAcrobatFallNoDamageDistanceRmCollectionCalculator extends ThiefAcrobatAbilityBaseRmCollectionCalculator {

    private $attribute_metadata;

    public function gather(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set, PlayerCharacterWeapon $player_character_weapon, AttributeMetadata $attribute_metadata) {

        $this->attribute_metadata = $attribute_metadata;
        $thief_acrobat_level = $this->getEquivalentFallNoDamageThiefLevel($character_details);
        if ($thief_acrobat_level < 1) {
            return;
        }
        
        $base_fall_no_damage = $this->getBaseFallNoDamageDistance($thief_acrobat_level);
        $this->getRmCollection()->add($base_fall_no_damage);

        $dexterity_fall_no_damage_distance = $this->getDexterityFallNoDamageDistance();
        $this->getRmCollection()->add($dexterity_fall_no_damage_distance);

    }

    private function getBaseFallNoDamageDistance($thief_acrobat_level) {
        $base_fall_no_damage_desc = 'Base Fall No Damage';
        $base_fall_no_damage_pct = $this->getThiefAcrobatLookupFunction()->getBaseFallNoDamageDistance($thief_acrobat_level);
        $base_fall_no_damage = new RmFactor($base_fall_no_damage_desc, $base_fall_no_damage_pct);

        return $base_fall_no_damage;
    }

    private function getEquivalentFallNoDamageThiefLevel(CharacterDetails $character_details) {
        return $character_details->getLevelForClass(THIEF_ACROBAT);
    }

    private function getDexterityFallNoDamageDistance() {
        $dexterity_adjustment_fall_no_damage_distance_desc = 'Dexterity Adjustment';
        $dexterity_adjustment_fall_no_damage_distance_pct = $this->attribute_metadata->getTumblingFallingDistanceDexterityAdjustment();
        $dexterity_fall_no_damage_distance = new RmFactor($dexterity_adjustment_fall_no_damage_distance_desc, $dexterity_adjustment_fall_no_damage_distance_pct);
        if ($dexterity_adjustment_fall_no_damage_distance_pct < 0) {
            $dexterity_fall_no_damage_distance->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $dexterity_fall_no_damage_distance;
    }
}
?>
