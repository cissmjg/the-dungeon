<?php

$errors = [];
$input = [];
$log = [];

require_once __DIR__ . '/validateCredentials.php';
$pdo = require_once __DIR__ . '/dbio/DBConnection.php';

validateSessionCredentials($pdo);

require_once __DIR__ . '/helper/RestHeaderHelper.php';
require_once __DIR__ . '/helper/CurlHelper.php';
require_once __DIR__ . '/helper/HtmlHelper.php';

require_once __DIR__ . '/classes/characterSummary.php';
require_once __DIR__ . '/classes/characterSummaryRenderer.php';
require_once __DIR__ . '/classes/skillCatalog.php';
require_once __DIR__ . '/classes/characterDetails.php';
require_once __DIR__ . '/classes/playerCharacterSkillSet.php';
require_once __DIR__ . '/helper/ActionBarHelper.php';

require_once __DIR__ . '/webio/playerName.php';
require_once __DIR__ . '/webio/characterName.php';
require_once __DIR__ . '/webio/playerCharacterWeaponSkillId.php';
require_once __DIR__ . '/webio/playerCharacterSkillId.php';
require_once __DIR__ . '/webio/playerCharacterWeaponTalentId.php';
require_once __DIR__ . '/webio/skillCatalogId.php';
require_once __DIR__ . '/webio/isSkillFocus.php';
require_once __DIR__ . '/webio/weaponProficiencyId.php';
require_once __DIR__ . '/webio/weapon2ProficiencyId.php';
require_once __DIR__ . '/webio/weaponSpecializationTypeId.php';

// Thief(-Acrobat) related skills
require_once __DIR__ . '/classes/skills/acrobatic.php';
require_once __DIR__ . '/classes/skills/agileAthlete.php';
require_once __DIR__ . '/classes/skills/balance.php';
require_once __DIR__ . '/classes/skills/climb.php';
require_once __DIR__ . '/classes/skills/decipherScript.php';
require_once __DIR__ . '/classes/skills/disableDevice.php';
require_once __DIR__ . '/classes/skills/hide.php';
require_once __DIR__ . '/classes/skills/jump.php';
require_once __DIR__ . '/classes/skills/moveSilently.php';
require_once __DIR__ . '/classes/skills/openLock.php';
require_once __DIR__ . '/classes/skills/pickPocket.php';
require_once __DIR__ . '/classes/skills/stealthy.php';
require_once __DIR__ . '/classes/skills/tumble.php';

// Populate player and character names in $input
getPlayerName($errors, $input);
getCharacterName($errors, $input);

// DEBUG SECTION
$debug_skills = true;
$debug_output = '';

$delete_form_id = 'deleteSkill';
$delete_skill_id = $delete_form_id . '-' . PLAYER_CHARACTER_SKILL_ID;

$add_form_id = 'addWeaponSkill';
$add_skill_form_id = $add_form_id . '-' . PLAYER_CHARACTER_SKILL_ID;

$form_id_lookup = new FormIdLookup($delete_form_id, $delete_skill_id, $add_form_id, $add_skill_form_id, WEAPON_PROFICIENCY_ID, WEAPON2_PROFICIENCY_ID, WEAPON_SPECIALIZATION_TYPE_ID);

$character_details = new CharacterDetails();
$character_details->init($pdo, $input[PLAYER_NAME], $input[CHARACTER_NAME], $errors);
if (count($errors) > 0) {
    die(json_encode($errors));
}

$the_skill_catalog = new SkillCatalog();
$the_skill_catalog->init($pdo, $errors);
if (count($errors) > 0) {
    die(json_encode($errors));
}

$player_character_skill_set = new PlayerCharacterSkillSet();
$player_character_skill_set->init($pdo, $input[PLAYER_NAME], $input[CHARACTER_NAME], $errors);
if (count($errors) > 0) {
    die(json_encode($errors));
}

$character_summary_renderer = new CharacterSummaryRenderer($input[CHARACTER_NAME]);
$character_summary_stats = $character_summary_renderer->renderCharacterDetails($character_details);

$page_title = $input[CHARACTER_NAME] . ' Skills';
$site_css_file = 'dnd-default.css';
$page_specific_js = 'editPlayerCharacterSkills.js';
$page_specific_css = 'editPlayerCharacterSkills.css';
$enable_toggle_panels = true;

$html_header = HtmlHelper::formatHtmlHeader($page_title, $site_css_file, $page_specific_js, $page_specific_css, $enable_toggle_panels);
echo $html_header;

$action_bar = buildActionBar($input[PLAYER_NAME], $input[CHARACTER_NAME]);

?>
<body>
<body>
    <form name="<?= $delete_form_id ?>" id="<?= $delete_form_id ?>" method="POST" action="<?= CurlHelper::buildCharacterActionRouterUrl() ?>">
        <input type="hidden" name="<?= CHARACTER_ACTION ?>" value="<?= CHARACTER_ACTION_DELETE_SKILL ?>">
        <input type="hidden" name="<?= PLAYER_NAME ?>" value="<?= $input[PLAYER_NAME] ?>">
        <input type="hidden" name="<?= CHARACTER_NAME ?>" value="<?= $input[CHARACTER_NAME] ?>">
        <input type="hidden" name="<?= PLAYER_CHARACTER_WEAPON_SKILL_ID ?>" id="<?= PLAYER_CHARACTER_WEAPON_SKILL_ID ?>" value="">
        <input type="hidden" name="<?= PLAYER_CHARACTER_SKILL_ID ?>" id="<?= $delete_skill_id ?>" value="">
    </form>
    <form name="<?= $add_form_id ?>" id="<?= $add_form_id ?>" method="POST" action="<?= CurlHelper::buildCharacterActionRouterUrl() ?>">
        <input type="hidden" name="<?= CHARACTER_ACTION ?>" value="<?= CHARACTER_ACTION_ADD_SKILL ?>">
        <input type="hidden" name="<?= PLAYER_NAME ?>" value="<?= $input[PLAYER_NAME] ?>">
        <input type="hidden" name="<?= CHARACTER_NAME ?>" value="<?= $input[CHARACTER_NAME] ?>">
        <input type="hidden" name="<?= PLAYER_CHARACTER_WEAPON_SKILL_ID ?>" id="<?= PLAYER_CHARACTER_WEAPON_SKILL_ID ?>" value="">
        <input type="hidden" name="<?= SKILL_CATALOG_ID ?>" id="<?= $add_skill_form_id ?>" value="">
        <input type="hidden" name="<?= IS_SKILL_FOCUS ?>" id="<?= IS_SKILL_FOCUS ?>" value="No">
        <input type="hidden" name="<?= WEAPON_PROFICIENCY_ID ?>" id="<?= WEAPON_PROFICIENCY_ID ?>" value="">
        <input type="hidden" name="<?= WEAPON2_PROFICIENCY_ID ?>" id="<?= WEAPON2_PROFICIENCY_ID ?>" value="">
        <input type="hidden" name="<?= WEAPON_SPECIALIZATION_TYPE_ID ?>" id="<?= WEAPON_SPECIALIZATION_TYPE_ID ?>" value="">
    </form>

    <div style="width: 100%; margin-bottom: 3px;"><span class="character_summary"><?= $character_summary_stats ?></span><span class="action_bar"><?= $action_bar ?></span></div>
    <h3>Thief(-Acrobat) related skills</h3>
    <?php
        $acrobatic = new Acrobatic($the_skill_catalog, $form_id_lookup);
        echo $acrobatic->render($character_details, $player_character_skill_set);

        $agile_athlete = new AgileAthlete($the_skill_catalog, $form_id_lookup);
        echo $agile_athlete->render($character_details, $player_character_skill_set);

        $balance = new Balance($the_skill_catalog, $form_id_lookup);
        echo $balance->render($character_details, $player_character_skill_set);

        $climb = new Climb($the_skill_catalog, $form_id_lookup);
        echo $climb->render($character_details, $player_character_skill_set);

        $decipher_script = new DecipherScript($the_skill_catalog, $form_id_lookup);
        echo $decipher_script->render($character_details, $player_character_skill_set);

        $disable_device = new DisableDevice($the_skill_catalog, $form_id_lookup);
        echo $disable_device->render($character_details, $player_character_skill_set);

        $hide = new Hide($the_skill_catalog, $form_id_lookup);
        echo $hide->render($character_details, $player_character_skill_set);

        $jump = new Jump($the_skill_catalog, $form_id_lookup);
        echo $jump->render($character_details, $player_character_skill_set);

        $move_silently = new MoveSilently($the_skill_catalog, $form_id_lookup);
        echo $move_silently->render($character_details, $player_character_skill_set);

        $open_lock = new OpenLock($the_skill_catalog, $form_id_lookup);
        echo $open_lock->render($character_details, $player_character_skill_set);

        $pick_pocket = new PickPocket($the_skill_catalog, $form_id_lookup);
        echo $pick_pocket->render($character_details, $player_character_skill_set);

        $stealthy = new Stealthy($the_skill_catalog, $form_id_lookup);
        echo $stealthy->render($character_details, $player_character_skill_set);

        $tumble = new Tumble($the_skill_catalog, $form_id_lookup);
        echo $tumble->render($character_details, $player_character_skill_set);

        if ($debug_skills) {
            $debug_output .= $acrobatic->dump();
            $debug_output .= $agile_athlete->dump();
            $debug_output .= $balance->dump();
            $debug_output .= $climb->dump();
            $debug_output .= $decipher_script->dump();
            $debug_output .= $disable_device->dump();
            $debug_output .= $hide->dump();
            $debug_output .= $jump->dump();
            $debug_output .= $move_silently->dump();
            $debug_output .= $open_lock->dump();
            $debug_output .= $pick_pocket->dump();
            $debug_output .= $stealthy->dump();
            $debug_output .= $tumble->dump();
        }

    ?>
<div>&nbsp;</div>
<?php if ($debug_skills): ?>
<div class="togglePanel">
    <a href="#"><span class="fa fa-plus" style="padding-right: 5px;"></span></a><span class="toggleHeader">Qualifications</span>
    <div class="togglePanelContent">
    <pre>
        <?php 
            echo $debug_output 
        ?>
    </pre>
    </div>
</div>
<?php endif ?>
</body>
</html>
<?php

function buildActionBar($player_name, $character_name) {
    $output_html  = ActionBarHelper::buildUserViewIcon($player_name, $character_name);
    $output_html .= '&nbsp;';
    $output_html .= ActionBarHelper::buildUserEditIcon($player_name, $character_name);
    $output_html .= '&nbsp;';

    return $output_html;
}

?>