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

class ThiefAcrobatHighJumpRmCollectionCalculator extends ThiefAcrobatAbilityBaseRmCollectionCalculator {

    private $attribute_metadata;

    public function gather(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set, PlayerCharacterWeapon $player_character_weapon, AttributeMetadata $attribute_metadata) {

        $this->attribute_metadata = $attribute_metadata;
        $thief_acrobat_level = $this->getEquivalentHighJumpThiefLevel($character_details, $player_character_skill_set);
        if ($thief_acrobat_level < 1) {
            return;
        }
        
        $base_high_jump = $this->getBaseHighJumpDistance($thief_acrobat_level);
        $this->getRmCollection()->add($base_high_jump);

        $thief_acrobat_race = $character_details->getRace();
        $thief_acrobat_race_id = $character_details->getRaceId();
        $racial_high_jump = $this->getRacialHighJumpDistance($thief_acrobat_race, $thief_acrobat_race_id);
        $this->getRmCollection()->add($racial_high_jump);

        $strength_high_jump = $this->getStrengthHighJump();
        $this->getRmCollection()->add($strength_high_jump);

        $jump_skill = $this->getSkillJumpSkillCount($player_character_skill_set);
        if (!empty($jump_skill)) {
            $this->getRmCollection()->add($jump_skill);
        }
    }

    private function getBaseHighJumpDistance($thief_acrobat_level) {
        $base_high_jump_desc = 'Base High Jump';
        $base_high_jump_pct = $this->getThiefAcrobatLookupFunction()->getBaseHighJumping($thief_acrobat_level);
        $base_high_jump = new RmFactor($base_high_jump_desc, $base_high_jump_pct);

        return $base_high_jump;
    }

    private function getRacialHighJumpDistance($thief_acrobat_race, $thief_acrobat_race_id) {
        $racial_adjustment_high_jump_desc = $thief_acrobat_race . ' racial adjustment';
        $racial_adjustment_high_jump_pct = $this->getThiefAcrobatLookupFunction()->getRacialAdjustmentForHighJumping($thief_acrobat_race_id);
        $racial_high_jump = new RmFactor($racial_adjustment_high_jump_desc, $racial_adjustment_high_jump_pct);
        if ($racial_adjustment_high_jump_pct < 0) {
            $racial_high_jump->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $racial_high_jump;
    }

    private function getStrengthHighJump() {
        $strength_adjustment_high_jump_desc = 'Strength Adjustment';
        $strength_adjustment_high_jump_pct = $this->attribute_metadata->getStrengthHighJumpAdjustment();
        $strength_high_jump = new RmFactor($strength_adjustment_high_jump_desc, $strength_adjustment_high_jump_pct);
        if ($strength_adjustment_high_jump_pct < 0) {
            $strength_high_jump->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $strength_high_jump;
    }

    private function getEquivalentHighJumpThiefLevel(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set) {
        $thief_acrobat_level = $character_details->getLevelForClass(THIEF_ACROBAT);
        $thief_acrobat_level = $thief_acrobat_level > 0 ? $thief_acrobat_level : 0;
        $count_arobatic_skill = count($player_character_skill_set->getAllSkillInstances(ACROBATIC));

        return $thief_acrobat_level + ($count_arobatic_skill * 2);
    }
    
    private function getSkillJumpSkillCount(PlayerCharacterSkillSet $player_character_skill_set) {
        $jump_skill = null;
        $count_jump_skill = count($player_character_skill_set->getAllSkillInstances(JUMP));
        if ($count_jump_skill > 0) {
            $jump_skill_desc = sprintf('Jump Skill (%d)', $count_jump_skill);
            $jump_skill_value = 0;
            $jump_skill = new RmFactor($jump_skill_desc, $jump_skill_value);
        }

        return $jump_skill;
    }
}
?>
