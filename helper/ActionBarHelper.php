<?php

require_once __DIR__ . '/../helper/CurlHelper.php';
require_once __DIR__ . '/../webio/characterAction.php';
require_once __DIR__ . '/../characterActionRoutes.php';

require_once __DIR__ . '/../webio/playerName.php';
require_once __DIR__ . '/../webio/characterName.php';
require_once __DIR__ . '/../webio/characterClassName.php';
require_once __DIR__ . '/../webio/playerCharacterWeaponId.php';
require_once __DIR__ . '/../webio/playerCharacterWeaponSkillId.php';

class ActionBarHelper {

    static function buildActionBar($playerName, $characterName) {
        return ActionBarHelper::buildUserViewIcon($playerName, $characterName) . '&nbsp;' . PHP_EOL;
    }

    static function buildUserViewIcon($player_name, $character_name) {
        $url_view_character = CurlHelper::buildCharacterActionRouterUrl();
        $url_view_character = CurlHelper::addParameter($url_view_character, CHARACTER_ACTION, CHARACTER_ACTION_VIEW_CHARACTER);
        $url_view_character = CurlHelper::addParameter($url_view_character, PLAYER_NAME, $player_name);
        $url_view_character = CurlHelper::addParameter($url_view_character, CHARACTER_NAME, $character_name);

        $icon_view_character = '<span class="fa-solid fa-user" style="color: black; cursor: pointer;" title="View ' . $character_name . '"></span>';
        $anchor_view_character = '<a href="' . $url_view_character . '">' . $icon_view_character . '</a>';

        return $anchor_view_character;
    }

    static function buildUserEditIcon($player_name, $character_name) {
        $url_edit_character = ActionBarHelper::buildUserEditUrl($player_name, $character_name);
        $icon_edit_character = '<span class="fa-solid fa-user-pen" style="color: black; cursor: pointer;" title="Update ' . $character_name . '"></span>';
        $anchor_edit_character = '<a href="' . $url_edit_character . '">' . $icon_edit_character . '</a>';

        return $anchor_edit_character;
    }

    static function buildUserEditUrl($player_name, $character_name) {
        $url_view_character = CurlHelper::buildCharacterActionRouterUrl();
        $url_view_character = CurlHelper::addParameter($url_view_character, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_CHARACTER);
        $url_view_character = CurlHelper::addParameter($url_view_character, PLAYER_NAME, $player_name);
        $url_view_character = CurlHelper::addParameter($url_view_character, CHARACTER_NAME, $character_name);

        return $url_view_character;
    }

    static function buildUserDeleteIcon($player_name, $character_name) {
        $url_delete_character = ActionBarHelper::buildDeleteCharacterUrl($player_name, $character_name);
        $icon_delete_character = '<span class="fa-solid fa-user-xmark" style="color: red; cursor: pointer;" title="Delete ' . $character_name . '"></span>';
        $anchor_edit_character = '<a href="' . $url_delete_character . '">' . $icon_delete_character . '</a>';

        return $anchor_edit_character;
    }

    static function buildDeleteCharacterUrl($player_name, $character_name) {
        $url = CurlHelper::buildUrl('crudCharacter');
        $url = CurlHelper::addParameter($url, PAGE_ACTION, 'delete');
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
    
        return $url;
    }

    static function buildEditSpellBookIcon($player_name, $character_name, $character_class_name) {
        $url_edit_spellbook = ActionBarHelper::buildEditSpellBookUrl($player_name, $character_name, $character_class_name, 'edit');
        $spell_book_icon = '<span class="fa-solid fa-book" style="cursor: pointer;" title="Edit Spellbook"></span>';

        return '<a href="' . $url_edit_spellbook . '">' . $spell_book_icon . '</a>';
    }

    static function buildDailyResetIcon($player_name, $character_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_DAILY_RESET);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
        $spell_book_icon = '<a href="' . $url . '">';
        $spell_book_icon .= '<span class="fa-solid fa-sun" style="cursor: pointer;" title="Daily Spell Reset"></span>';
        $spell_book_icon .= '</a>';

        return $spell_book_icon;
    }
    
    static function buildEditSpellBookUrl($player_name, $character_name, $character_class, $page_action) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_SPELLBOOK);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
        $url = CurlHelper::addParameter($url, CHARACTER_CLASS_NAME, $character_class);
        $url = CurlHelper::addParameter($url, PAGE_ACTION, $page_action);

        return $url;
    }

    static function buildReadySpellsIcon($player_name, $character_name) {
        $output_html = '';
        $url_ready_spells = ActionBarHelper::buildEditReadySpellsUrl($player_name, $character_name);
        $ready_spells_icon = '<span class="fa-solid fa-wand-sparkles" style="color: dodgerblue; cursor: pointer;" title="Use Spells"></span>';
        $output_html .= '<a href="' . $url_ready_spells . '">' . $ready_spells_icon . '</a>';
    
        return $output_html;
    }
    
    static function buildEditReadySpellsUrl($player_name, $character_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_READY_SPELLS);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
    
        return $url;
    }

    static function buildReadyGMSpellsIcon($player_name, $character_name) {
        $output_html = '';
        $url_ready_spells = ActionBarHelper::buildEditGMReadySpellsUrl($player_name, $character_name);
        $ready_spells_icon = '<span class="fa-solid fa-wand-sparkles" style="color: dodgerblue; cursor: pointer;" title="Use Spells"></span>';
        $output_html .= '<a href="' . $url_ready_spells . '">' . $ready_spells_icon . '</a>';
    
        return $output_html;
    }
    
    static function buildEditGMReadySpellsUrl($player_name, $character_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_GM_READY_SPELLS);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
    
        return $url;
    }

    static function buildEditWeaponsIcon($player_name, $character_name) {
        $output_html = '';
        $url = ActionBarHelper::buildEditWeaponsUrl($player_name, $character_name);
        $edit_weapons_icon = '<span class="fa-solid fa-sword" style="cursor: pointer;" title="Edit Weapons"></span>';
        $output_html .= '<a href="' . $url . '">' . $edit_weapons_icon . '</a>';

        return $output_html;
    }

    static function buildEditWeaponsUrl($player_name, $character_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_PLAYER_CHARACTER_WEAPONS);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
    
        return $url;
    }

    static function buildEditPlayerCharacterWeapon($player_name, $character_name, $player_character_weapon_id) {
        $url = ActionBarHelper::buildEditPlayerCharacterWeaponUrl($player_name, $character_name, $player_character_weapon_id);
        $edit_weapon_icon = '<span class="fa-solid fa-pen" style="cursor: pointer; color: black;" title="Edit Weapon"></span>';
        $output_html = '<a href="' . $url . '">' . $edit_weapon_icon . '</a>';

        return $output_html;
    } 

    static function buildEditPlayerCharacterWeaponUrl($player_name, $character_name, $player_character_weapon_id) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_UPDATE_PLAYER_CHARACTER_WEAPON);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
        $url = CurlHelper::addParameter($url, PLAYER_CHARACTER_WEAPON_ID, $player_character_weapon_id);

        return $url;
    }

    static function buildEditPlayerCharacterWeaponProficienciesIcon($player_name, $character_name) {
        $url = ActionBarHelper::buildEditPlayerCharacterWeaponProficienciesUrl($player_name, $character_name);
        $edit_weapon_icon = '<span class="fa-solid fa-swords" style="cursor: pointer; color: black;" title="Edit Proficiencies"></span>';
        $output_html = '<a href="' . $url . '">' . $edit_weapon_icon . '</a>';

        return $output_html;
    } 

    static function buildEditPlayerCharacterWeaponProficienciesUrl($player_name, $character_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_PLAYER_CHARACTER_WEAPON_PROFICIENCIES);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);

        return $url;
    }

    static function buildEditPlayerCharacterWeaponTalentIcon($player_name, $character_name, $player_character_weapon_proficiency_id) {
        $url = ActionBarHelper::buildEditPlayerCharacterWeaponTalentUrl($player_name, $character_name, $player_character_weapon_proficiency_id);
        $edit_weapon_icon = '<span class="fa-solid fa-pen" style="cursor: pointer; color: black;" title="Edit Proficiencies"></span>';
        $output_html = '<a href="' . $url . '">' . $edit_weapon_icon . '</a>';

        return $output_html;
    } 

    static function buildEditPlayerCharacterWeaponTalentUrl($player_name, $character_name, $player_character_weapon_proficiency_id) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_WEAPON_TALENTS);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
        $url = CurlHelper::addParameter($url, PLAYER_CHARACTER_WEAPON_SKILL_ID, $player_character_weapon_proficiency_id);

        return $url;
    }

    static function buildEditPlayerCharacterSkillsIcon($player_name, $character_name) {
        $output_html = '';
        $url = ActionBarHelper::buildEditSkillsUrl($player_name, $character_name);
        $edit_skills_icon = '<span class="fa-solid fa-transporter" style="cursor: pointer; color: black;" title="Edit Skills"></span>';
        $output_html .= '<a href="' . $url . '">' . $edit_skills_icon . '</a>';

        return $output_html;
    }

    static function buildEditSkillsUrl($player_name, $character_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_SKILLS);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
    
        return $url;
    }

    static function buildPromoteClassIcon($player_name, $character_name, $character_class_name) {
        $output_html = '&nbsp;';
        $url_promote_class = ActionBarHelper::buildPromoteUrl($player_name, $character_name, $character_class_name);
        $url_promote_icon = '<span class="fa-solid fa-arrow-up-right-dots" style="color: blue; cursor: pointer;" title="Promote"></span>';
        $output_html .= '<a href="' . $url_promote_class . '">' . $url_promote_icon . '</a>';

        return $output_html;
    }

    static function buildPromoteUrl($player_name, $character_name, $character_class_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_PROMOTE);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);
        $url = CurlHelper::addParameter($url, CHARACTER_CLASS_NAME, $character_class_name);
        
        return $url;
    }
    
    static function buildEditExtraSlotIcon($player_name, $character_name) {
        $output_html  = '&nbsp;';
        $url_edit_extra_slot = ActionBarHelper::buildEditExtraSlotUrl($player_name, $character_name);
        $edit_extra_slot_icon = '<span class="fa-solid fa-square-minus" style="color: blue; cursor: pointer;" title="Edit Extra Slot"></span>';
        $output_html .= '<a href="' . $url_edit_extra_slot . '">' . $edit_extra_slot_icon . '</a>';
        
        return $output_html;
    }
    
    static function buildEditExtraSlotUrl($player_name, $character_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_EXTRA_SLOTS);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);

        return $url;
    }

    static function buildEditCombatSummaryIcon($player_name, $character_name) {
        $output_html  = '&nbsp;';
        $url_edit_combat_summary = ActionBarHelper::buildEditCombatSummaryUrl($player_name, $character_name);
        $icon_edit_combat_summary = '<span class="fa-solid fa-gear style="color: blue; cursor: pointer;" title="Edit Weapon Order"></span>';
        $output_html .= '<a href="' . $url_edit_combat_summary . '">' . $icon_edit_combat_summary . '</a>';
        
        return $output_html;
    }

    static function buildEditCombatSummaryUrl($player_name, $character_name) {
        $url = CurlHelper::buildCharacterActionRouterUrl();
        $url = CurlHelper::addParameter($url, CHARACTER_ACTION, CHARACTER_ACTION_EDIT_COMBAT_SUMMARY);
        $url = CurlHelper::addParameter($url, PLAYER_NAME, $player_name);
        $url = CurlHelper::addParameter($url, CHARACTER_NAME, $character_name);

        return $url;
    }
}
