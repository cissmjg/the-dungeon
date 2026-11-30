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

class ThiefAcrobatPoleVaultRmCollectionCalculator extends ThiefAcrobatAbilityBaseRmCollectionCalculator {

    private $attribute_metadata;

    public function gather(CharacterDetails $character_details, PlayerCharacterSkillSet $player_character_skill_set, PlayerCharacterWeapon $player_character_weapon, AttributeMetadata $attribute_metadata) {

        $this->attribute_metadata = $attribute_metadata;
        $thief_acrobat_level = $this->getEquivalentPoleVaultThiefLevel($character_details);
        if ($thief_acrobat_level < 1) {
            return;
        }
        
        $base_pole_vault = $this->getBasePoleVaultPct($thief_acrobat_level);
        $this->getRmCollection()->add($base_pole_vault);

        $thief_acrobat_race = $character_details->getRace();
        $thief_acrobat_race_id = $character_details->getRaceId();
        $racial_pole_vault = $this->getRacialPoleVaultPct($thief_acrobat_race, $thief_acrobat_race_id);
        $this->getRmCollection()->add($racial_pole_vault);

        $dexterity_pole_vault = $this->getDexterityPoleVault();
        $this->getRmCollection()->add($dexterity_pole_vault);
    }

    private function getBasePoleVaultPct($thief_acrobat_level) {
        $base_pole_vault_desc = 'Base Pole Vaulting';
        $base_pole_vault_pct = $this->getThiefAcrobatLookupFunction()->getBasePoleVaulting($thief_acrobat_level);
        $base_pole_vault = new RmFactor($base_pole_vault_desc, $base_pole_vault_pct);

        return $base_pole_vault;
    }

    private function getRacialPoleVaultPct($thief_acrobat_race, $thief_acrobat_race_id) {
        $racial_adjustment_pole_vault_desc = $thief_acrobat_race . ' racial adjustment';
        $racial_adjustment_pole_vault_pct = $this->getThiefAcrobatLookupFunction()->getRacialAdjustmentForPoleVaulting($thief_acrobat_race_id);
        $racial_pole_vault = new RmFactor($racial_adjustment_pole_vault_desc, $racial_adjustment_pole_vault_pct);
        if ($racial_adjustment_pole_vault_pct < 0) {
            $racial_pole_vault->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $racial_pole_vault;
    }

    private function getDexterityPoleVault() {
        $dexterity_adjustment_pole_vault_desc = 'Dexterity Adjustment';
        $dexterity_adjustment_pole_vault_pct = $this->attribute_metadata->getPoleVaultingDexterityAdjustment();
        $dexterity_pole_vault = new RmFactor($dexterity_adjustment_pole_vault_desc, $dexterity_adjustment_pole_vault_pct);
        if ($dexterity_adjustment_pole_vault_pct < 0) {
            $dexterity_pole_vault->setRmCategory(ROLL_MODIFIER_PENALTY);
        }

        return $dexterity_pole_vault;
    }

    private function getEquivalentPoleVaultThiefLevel(CharacterDetails $character_details) {
        return $character_details->getLevelForClass(THIEF_ACROBAT);
    }
}
?>
