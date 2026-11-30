<?php
require_once __DIR__ . '/../characterDetails.php';
require_once __DIR__ . '/../playerCharacterSkillSet.php';
require_once __DIR__ . '/../playerCharacterWeapon.php';
require_once __DIR__ . '/../attributeMetadata.php';
require_once __DIR__ . '/../rollModifier/rmFactor.php';

require_once __DIR__ . '/../../dbio/constants/characterClasses.php';
require_once __DIR__ . '/../../dbio/constants/skills.php';

require_once 'thiefClassAttributeBuilder.php';
require_once 'thiefAbilityBaseRmCollectionCalculator.php';

require_once 'thiefAcrobatBroadJumpRunningRmCollectionCalculator.php';
require_once 'thiefAcrobatBroadJumpStandingRmCollectionCalculator.php';
require_once 'thiefAcrobatFallNoDamagePctRmCollectionCalculator.php';
require_once 'thiefAcrobatFallNoDamageDistanceRmCollectionCalculator.php';
require_once 'thiefAcrobatHighJumpRmCollectionCalculator.php';
require_once 'thiefAcrobatPoleVaultRmCollectionCalculator.php';
require_once 'thiefAcrobatTightropeWalkingRmCollectionCalculator.php';
require_once 'thiefAcrobatTumbleAttackRmCollectionCalculator.php';
require_once 'thiefAcrobatTumbleEvadeRmCollectionCalculator.php';

const THIEF_CLASS_NAME = "Thief";

class ThiefAcrobatClassAttributeBuilder extends ClassAttributeBuilder {

    private $character_details;
    public function getCharacterDetails() {
        return $this->character_details;
    }

    public function setCharacterDetails($character_details) {
        $this->character_details = $character_details;
    }

    private $player_character_skill_set;
    public function getPlayerCharacterSkillSet() {
        return $this->player_character_skill_set;
    }

    public function setPlayerCharacterSkillSet($player_character_skill_set) {
        $this->player_character_skill_set = $player_character_skill_set;
    }

    private $player_character_weapon;
    public function getPlayerCharacterWeapon() {
        return $this->player_character_weapon;
    }

    private $attribute_metadata;
    public function getAttributeMetadata() {
        return $this->attribute_metadata;
    }

    public function setAttributeMetadata($attribute_metadata) {
        $this->attribute_metadata = $attribute_metadata;
    }

    public function __construct($class_id, CharacterDetails $character_details) {
        parent::__construct($class_id, $character_details);
        $this->player_character_weapon = new PlayerCharacterWeapon();
    }

    public function init() {
        $character_level = $this->getAccountClassSummary()->getClassLevel();
        $class_attribute_set = $this->getClassAttributeSet();

        $thief_class_attribute_builder = new ThiefClassAttributeBuilder(THIEF, $this->getCharacterDetails());
        $thief_class_attribute_builder->setAttributeMetadata($this->getAttributeMetadata());
        $thief_class_attribute_builder->setPlayerCharacterSkillSet($this->getPlayerCharacterSkillSet());
        $thief_class_attribute_builder->setCharacterDetails($this->getCharacterDetails());
        $thief_level_for_acrobat = ThiefAbilityBaseRmCollectionCalculator::getEquivalentThiefLevelForAcrobat();
        $thief_account_class_summary = new AccountClassSummary(THIEF_CLASS_NAME, $thief_level_for_acrobat, array());
        $thief_class_attribute_builder->setAccountClassSummary($thief_account_class_summary);
        $thief_class_attribute_builder->init();

        // Add thief class attributes to thief-acrobat
        $this->getClassAttributeSet()->addAll($thief_class_attribute_builder->getClassAttributeSet()->getAll());

        $tightrope_walk_calculator = new ThiefAcrobatTightropeWalkingRmCollectionCalculator();
        $tightrope_walk_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $tightrope_walk_value = $tightrope_walk_calculator->aggregate();
        $class_attribute_set->addClassAttributeWithCollection('Tightrope Walking', $tightrope_walk_calculator->getRmCollection(), sprintf("%d%%", $tightrope_walk_value));

        $pole_vault_calculator = new ThiefAcrobatPoleVaultRmCollectionCalculator();
        $pole_vault_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $pole_vault_value = $pole_vault_calculator->aggregate();
        $class_attribute_set->addClassAttributeWithCollection('Pole Vaulting', $pole_vault_calculator->getRmCollection(), sprintf("%d'", $pole_vault_value));

        // Get the Jump skill bonus
        $jump_skill_bonus = $this->getJumpSkillBonus($this->getPlayerCharacterSkillSet());

        $high_jump_calculator = new ThiefAcrobatHighJumpRmCollectionCalculator();
        $high_jump_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $high_jump_value = $high_jump_calculator->aggregate() * $jump_skill_bonus;
        $class_attribute_set->addClassAttributeWithCollection('High Jumping', $high_jump_calculator->getRmCollection(), sprintf("%.2f'", $high_jump_value));

        $broad_jump_standing_calculator = new ThiefAcrobatBroadJumpStandingRmCollectionCalculator();
        $broad_jump_standing_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $broad_jump_standing_value = $broad_jump_standing_calculator->aggregate() * $jump_skill_bonus;
        $class_attribute_set->addClassAttributeWithCollection('Broad Jump (Standing)', $broad_jump_standing_calculator->getRmCollection(), sprintf("%.2f'", $broad_jump_standing_value));

        $broad_jump_running_calculator = new ThiefAcrobatBroadJumpRunningRmCollectionCalculator();
        $broad_jump_running_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $broad_jump_running_value = $broad_jump_running_calculator->aggregate() * $jump_skill_bonus;
        $class_attribute_set->addClassAttributeWithCollection('Broad Jump (Running)', $broad_jump_running_calculator->getRmCollection(), sprintf("%.2f'", $broad_jump_running_value));

        $tumble_attack_calculator = new ThiefAcrobatTumbleAttackRmCollectionCalculator();
        $tumble_attack_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $tumble_attack_value = $tumble_attack_calculator->aggregate();
        $class_attribute_set->addClassAttributeWithCollection('Tumble Maneuver (Attack)', $tumble_attack_calculator->getRmCollection(), sprintf("%d%%", $tumble_attack_value));

        $tumble_evade_calculator = new ThiefAcrobatTumbleEvadeRmCollectionCalculator();
        $tumble_evade_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $tumble_evade_value = $tumble_evade_calculator->aggregate();
        $class_attribute_set->addClassAttributeWithCollection('Tumble Maneuver (Evade)', $tumble_evade_calculator->getRmCollection(), sprintf("%d%%", $tumble_evade_value));

        $tumble_fall_pct_calculator = new ThiefAcrobatFallNoDamagePctRmCollectionCalculator();
        $tumble_fall_pct_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $tumble_fall_pct_value = $tumble_fall_pct_calculator->aggregate();

        $tumble_fall_distance_calculator = new ThiefAcrobatFallNoDamageDistanceRmCollectionCalculator();
        $tumble_fall_distance_calculator->gather($this->getCharacterDetails(), $this->getPlayerCharacterSkillSet(), $this->getPlayerCharacterWeapon(), $this->getAttributeMetadata());
        $tumble_fall_distance_value = $tumble_fall_distance_calculator->aggregate();
        $class_attribute_set->addClassAttributeWithCollection('Tumble Maneuver (Fall)', $tumble_fall_distance_calculator->getRmCollection()->addAll($tumble_fall_pct_calculator->getRmCollection()), sprintf("%d%%,%d'", $tumble_fall_pct_value, $tumble_fall_distance_value));
    }

    private function getJumpSkillBonus(PlayerCharacterSkillSet $player_character_skill_set) {
        $jump_skill_bonus = 1.0;
        
        $count_jump_skill_bonus = count($player_character_skill_set->getAllSkillInstances(JUMP));
        if ($count_jump_skill_bonus > 0) {
            $jump_skill_bonus += (0.2 * $count_jump_skill_bonus);
        }

        return $jump_skill_bonus;
    }
}
?>