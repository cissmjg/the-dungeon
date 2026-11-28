<?php

require_once __DIR__ . '/../rollModifier/rmCollection.php';
require_once __DIR__ . '/../rollModifier/rmCollectionCalculator.php';
require_once 'thiefFunctionLookup.php';

abstract class ThiefAbilityBaseRmCollectionCalculator extends RmCollectionCalculator {
    protected $rm_thief_collection;
    public function getRmCollection() {
        return $this->rm_thief_collection;
    }

    protected $rm_thief_lookup;
    public function getThiefLookupFunction() {
        return $this->rm_thief_lookup;
    }

    public function __construct() {
        $this->rm_thief_collection = new RmCollection();
        $this->rm_thief_lookup = new ThiefFunctionLookup();
    }

    private static $level = 5;
    private $equivalent_thief_acrobat_level = 5;
    protected function getEquivalentThiefAcrobatLevel() {
        return $this->equivalent_thief_acrobat_level;
    }

    public static function getEquivalentThiefLevelForAcrobat() {
        return ThiefAbilityBaseRmCollectionCalculator::$level;
    }
}
?>