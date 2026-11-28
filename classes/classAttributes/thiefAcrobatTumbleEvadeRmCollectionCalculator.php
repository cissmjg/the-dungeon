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

class ThiefAcrobatTumbleEvadeRmCollectionCalculator extends ThiefAcrobatAbilityBaseRmCollectionCalculator {

    private $attribute_metadata;

    public function gather(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set, PlayerCharacterWeapon $player_character_weapon, AttributeMetadata $attribute_metadata) {

        $this->attribute_metadata = $attribute_metadata;
        $thief_acrobat_level = $this->getEquivalentTumbleEvadeThiefLevel($character_details, $player_character_skill_set);
        if ($thief_acrobat_level < 1) {
            return;
        }
        
        $base_tumble_evade = $this->getBaseTumbleEvadePct($thief_acrobat_level);
        $this->getRmCollection()->add($base_tumble_evade);

        $thief_acrobat_race = $character_details->getRace();
        $thief_acrobat_race_id = $character_details->getRaceId();
        $racial_tumble_evade = $this->getRacialTumbleEvadePct($thief_acrobat_race, $thief_acrobat_race_id);
        $this->getRmCollection()->add($racial_tumble_evade);

        $dexterity_tumble_evade = $this->getDexterityTumbleEvade();
        $this->getRmCollection()->add($dexterity_tumble_evade);
    }

    private function getBaseTumbleEvadePct($thief_acrobat_level) {
        $base_tumble_evade_desc = 'Base Tumble (Evade)';
        $base_tumble_evade_pct = $this->getThiefAcrobatLookupFunction()->getBaseTumbleEvade($thief_acrobat_level);
        $base_tumble_evade = new RmFactor($base_tumble_evade_desc, $base_tumble_evade_pct);

        return $base_tumble_evade;
    }

    private function getRacialTumbleEvadePct($thief_acrobat_race, $thief_acrobat_race_id) {
        $racial_adjustment_tumble_evade_desc = $thief_acrobat_race . ' racial adjustment';
        $racial_adjustment_tumble_evade_pct = $this->getThiefAcrobatLookupFunction()->getRacialAdjustmentForTumbleEvade($thief_acrobat_race_id);
        $racial_tumble_evade = new RmFactor($racial_adjustment_tumble_evade_desc, $racial_adjustment_tumble_evade_pct);
        if ($racial_adjustment_tumble_evade_pct < 0) {
            $racial_tumble_evade->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $racial_tumble_evade;
    }

    private function getDexterityTumbleEvade() {
        $dexterity_adjustment_tumble_evade_desc = 'Dexterity Adjustment';
        $dexterity_adjustment_tumble_evade_pct = $this->attribute_metadata->getTumblingEvasionDexterityAdjustment();
        $dexterity_tumble_evade = new RmFactor($dexterity_adjustment_tumble_evade_desc, $dexterity_adjustment_tumble_evade_pct);
        if ($dexterity_adjustment_tumble_evade_pct < 0) {
            $dexterity_tumble_evade->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $dexterity_tumble_evade;
    }

    private function getEquivalentTumbleEvadeThiefLevel(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set) {
        $thief_acrobat_level = $character_details->getLevelForClass(THIEF_ACROBAT);

        $thief_acrobat_level = $thief_acrobat_level > 0 ? $thief_acrobat_level : 0;
        $count_tumble_skill = count($player_character_skill_set->getAllSkillInstances(TUMBLE));
        $count_acrobatic_skill = count($player_character_skill_set->getAllSkillInstances(ACROBATIC));

        return $thief_acrobat_level + $count_tumble_skill + ($count_acrobatic_skill * 2);
    }
}
?>
