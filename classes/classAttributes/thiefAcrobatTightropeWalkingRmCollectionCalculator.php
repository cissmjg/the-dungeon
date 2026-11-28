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

class ThiefAcrobatTightropeWalkingRmCollectionCalculator extends ThiefAcrobatAbilityBaseRmCollectionCalculator {

    private $attribute_metadata;

    public function gather(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set, PlayerCharacterWeapon $player_character_weapon, AttributeMetadata $attribute_metadata) {

        $this->attribute_metadata = $attribute_metadata;
        $thief_acrobat_level = $this->getEquivalentTightropeWalkingThiefLevel($character_details);
        if ($thief_acrobat_level < 1) {
            return;
        }
        
        $base_tightrope_walking = $this->getBaseTightropeWalkingPct($thief_acrobat_level);
        $this->getRmCollection()->add($base_tightrope_walking);

        $thief_acrobat_race = $character_details->getRace();
        $thief_acrobat_race_id = $character_details->getRaceId();
        $racial_tightrope_walking = $this->getRacialTightropeWalkingPct($thief_acrobat_race, $thief_acrobat_race_id);
        $this->getRmCollection()->add($racial_tightrope_walking);

        $tighttope_walking_skill = $this->getSkillTightropeWalkingPct($player_character_skill_set);
        if (!empty($tighttope_walking_skill)) {
            $this->getRmCollection()->add($tighttope_walking_skill);
        }

        $dexterity_tightrope_walking = $this->getDexterityTightropeWalking();
        $this->getRmCollection()->add($dexterity_tightrope_walking);
    }

    private function getBaseTightropeWalkingPct($thief_acrobat_level) {
        $base_tightrope_walking_desc = 'Base Tightrope Walking';
        $base_tightrope_walking_pct = $this->getThiefAcrobatLookupFunction()->getBaseTightropeWalking($thief_acrobat_level);
        $base_tightrope_walking = new RmFactor($base_tightrope_walking_desc, $base_tightrope_walking_pct);

        return $base_tightrope_walking;
    }

    private function getRacialTightropeWalkingPct($thief_acrobat_race, $thief_acrobat_race_id) {
        $racial_adjustment_tightrope_walking_desc = $thief_acrobat_race . ' racial adjustment';
        $racial_adjustment_tightrope_walking_pct = $this->getThiefAcrobatLookupFunction()->getRacialAdjustmentForTightropeWalking($thief_acrobat_race_id);
        $racial_tightrope_walking = new RmFactor($racial_adjustment_tightrope_walking_desc, $racial_adjustment_tightrope_walking_pct);
        if ($racial_adjustment_tightrope_walking_pct < 0) {
            $racial_tightrope_walking->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $racial_tightrope_walking;
    }

    private function getDexterityTightropeWalking() {
        $dexterity_adjustment_tightrope_walking_desc = 'Dexterity Adjustment';
        $dexterity_adjustment_tightrope_walking_pct = $this->attribute_metadata->getTightropeWalkingDexterityAdjustment();
        $dexterity_tightrope_walking = new RmFactor($dexterity_adjustment_tightrope_walking_desc, $dexterity_adjustment_tightrope_walking_pct);
        if ($dexterity_adjustment_tightrope_walking_pct < 0) {
            $dexterity_tightrope_walking->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $dexterity_tightrope_walking;
    }

    private function getEquivalentTightropeWalkingThiefLevel(CharacterDetails $character_details) {
        return $character_details->getLevelForClass(THIEF_ACROBAT);
    }

    private function getSkillTightropeWalkingPct(PlayerCharacterSkillSet $player_character_skill_set) {
        $tightrope_walking_balance = null;
        $count_balance_skill = count($player_character_skill_set->getAllSkillInstances(BALANCE));
        if ($count_balance_skill > 0) {
            $tightrope_walking_balance_desc = 'Balance Skill';
            $tightrope_walking_balance_value = $count_balance_skill * 10;
            $tightrope_walking_balance = new RmFactor($tightrope_walking_balance_desc, $tightrope_walking_balance_value);
        }

        return $tightrope_walking_balance;
    }
}
?>
