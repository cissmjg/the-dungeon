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

class ThiefAcrobatFallNoDamagePctRmCollectionCalculator extends ThiefAcrobatAbilityBaseRmCollectionCalculator {

    private $attribute_metadata;

    public function gather(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set, PlayerCharacterWeapon $player_character_weapon, AttributeMetadata $attribute_metadata) {

        $this->attribute_metadata = $attribute_metadata;
        $thief_acrobat_level = $this->getEquivalentFallNoDamageThiefLevel($character_details);
        if ($thief_acrobat_level < 1) {
            return;
        }
        
        $base_fall_no_damage = $this->getBaseFallNoDamagePct($thief_acrobat_level);
        $this->getRmCollection()->add($base_fall_no_damage);

        $thief_acrobat_race = $character_details->getRace();
        $thief_acrobat_race_id = $character_details->getRaceId();
        $racial_fall_no_damage = $this->getRacialFallNoDamagePct($thief_acrobat_race, $thief_acrobat_race_id);
        $this->getRmCollection()->add($racial_fall_no_damage);
    }

    private function getBaseFallNoDamagePct($thief_acrobat_level) {
        $base_fall_no_damage_desc = 'Base Fall No Damage';
        $base_fall_no_damage_pct = $this->getThiefAcrobatLookupFunction()->getBaseFallNoDamagePercentage($thief_acrobat_level);
        $base_fall_no_damage = new RmFactor($base_fall_no_damage_desc, $base_fall_no_damage_pct);

        return $base_fall_no_damage;
    }

    private function getRacialFallNoDamagePct($thief_acrobat_race, $thief_acrobat_race_id) {
        $racial_adjustment_fall_no_damage_desc = $thief_acrobat_race . ' racial adjustment';
        $racial_adjustment_fall_no_damage_pct = $this->getThiefAcrobatLookupFunction()->getRacialAdjustmentForFallNoDamagePercentage($thief_acrobat_race_id);
        $racial_fall_no_damage = new RmFactor($racial_adjustment_fall_no_damage_desc, $racial_adjustment_fall_no_damage_pct);
        if ($racial_adjustment_fall_no_damage_pct < 0) {
            $racial_fall_no_damage->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $racial_fall_no_damage;
    }

    private function getEquivalentFallNoDamageThiefLevel(CharacterDetails $character_details) {
        return $character_details->getLevelForClass(THIEF_ACROBAT);
    }
}
?>
