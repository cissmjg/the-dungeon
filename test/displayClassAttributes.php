<?php
require_once __DIR__ . '/../classes/playerCharacterSkillSet.php';
require_once __DIR__ . '/../classes/characterDetails.php';
require_once __DIR__ . '/../classes/attributeMetadata.php';
require_once __DIR__ . '/../classes/rowClassManager.php';
require_once __DIR__ . '/../classes/playerCharacterClassAttributeRenderer.php';

    $character_name = $argv[1];
    if (empty($character_name)) {
        echo 'Character name is required' . PHP_EOL;
        exit;
    }

    // PlayerCharacterDetails
    $character_details_file_name = sprintf("data/%s_character_details.json", $character_name);
    $character_details_json = json_decode(file_get_contents($character_details_file_name));
    $character_details = new CharacterDetails();
    $character_details->fromJSON($character_details_json);

    // PlayerCharacterSkillSet
    $skill_set_file_name = sprintf("data/%s_skill_set.json", $character_name);
    $skill_set_json = json_decode(file_get_contents($skill_set_file_name));
    $player_character_skill_set = new PlayerCharacterSkillSet();
    $player_character_skill_set->fromJSON($skill_set_json);

    // AttributeMetadata
    $attribute_metadata = new AttributeMetadata($character_details);

    // Row Class Manager
    $row_class_manager = new RowClassManager();

    $player_character_class_attribute_renderer = new PlayerCharacterClassAttributeRenderer($player_character_skill_set, $character_details, $attribute_metadata, $row_class_manager);
    echo $player_character_class_attribute_renderer->render();
?>