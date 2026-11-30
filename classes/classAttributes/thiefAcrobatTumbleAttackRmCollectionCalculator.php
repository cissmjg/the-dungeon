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

class ThiefAcrobatTumbleAttackRmCollectionCalculator extends ThiefAcrobatAbilityBaseRmCollectionCalculator {

    private $attribute_metadata;

    public function gather(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set, PlayerCharacterWeapon $player_character_weapon, AttributeMetadata $attribute_metadata) {

        $this->attribute_metadata = $attribute_metadata;
        $thief_acrobat_level = $this->getEquivalentTumbleAttackThiefLevel($character_details, $player_character_skill_set);
        if ($thief_acrobat_level < 1) {
            return;
        }
        
        $base_tumble_attack = $this->getBaseTumbleAttackPct($thief_acrobat_level);
        $this->getRmCollection()->add($base_tumble_attack);

        $thief_acrobat_race = $character_details->getRace();
        $thief_acrobat_race_id = $character_details->getRaceId();
        $racial_tumble_attack = $this->getRacialTumbleAttackPct($thief_acrobat_race, $thief_acrobat_race_id);
        $this->getRmCollection()->add($racial_tumble_attack);

        $dexterity_tumble_attack = $this->getDexterityTumbleAttack();
        $this->getRmCollection()->add($dexterity_tumble_attack);
    }

    private function getBaseTumbleAttackPct($thief_acrobat_level) {
        $base_tumble_attack_desc = 'Base Tumble (Attack)';
        $base_tumble_attack_pct = $this->getThiefAcrobatLookupFunction()->getBaseTumbleAttack($thief_acrobat_level);
        $base_tumble_attack = new RmFactor($base_tumble_attack_desc, $base_tumble_attack_pct);

        return $base_tumble_attack;
    }

    private function getRacialTumbleAttackPct($thief_acrobat_race, $thief_acrobat_race_id) {
        $racial_adjustment_tumble_attack_desc = $thief_acrobat_race . ' racial adjustment';
        $racial_adjustment_tumble_attack_pct = $this->getThiefAcrobatLookupFunction()->getRacialAdjustmentForTumbleAttack($thief_acrobat_race_id);
        $racial_tumble_attack = new RmFactor($racial_adjustment_tumble_attack_desc, $racial_adjustment_tumble_attack_pct);
        if ($racial_adjustment_tumble_attack_pct < 0) {
            $racial_tumble_attack->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $racial_tumble_attack;
    }

    private function getDexterityTumbleAttack() {
        $dexterity_adjustment_tumble_attack_desc = 'Dexterity Adjustment';
        $dexterity_adjustment_tumble_attack_pct = $this->attribute_metadata->getTumblingAttacksDexterityAdjustment();
        $dexterity_tumble_attack = new RmFactor($dexterity_adjustment_tumble_attack_desc, $dexterity_adjustment_tumble_attack_pct);
        if ($dexterity_adjustment_tumble_attack_pct < 0) {
            $dexterity_tumble_attack->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $dexterity_tumble_attack;
    }

    private function getEquivalentTumbleAttackThiefLevel(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set) {
        $thief_acrobat_level = $character_details->getLevelForClass(THIEF_ACROBAT);

        $thief_acrobat_level = $thief_acrobat_level > 0 ? $thief_acrobat_level : 0;
        $count_tumble_skill = count($player_character_skill_set->getAllSkillInstances(TUMBLE));
        $count_acrobatic_skill = count($player_character_skill_set->getAllSkillInstances(ACROBATIC));

        return $thief_acrobat_level + $count_tumble_skill + ($count_acrobatic_skill * 2);
    }
}
?>
