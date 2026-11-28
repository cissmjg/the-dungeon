<?php

require_once __DIR__ . '/../rollModifier/rmCollection.php';
require_once __DIR__ . '/../rollModifier/rmCollectionCalculator.php';
require_once 'thiefAcrobatFunctionLookup.php';

abstract class ThiefAcrobatAbilityBaseRmCollectionCalculator extends RmCollectionCalculator {
    protected $rm_thief_acrobat_collection;
    public function getRmCollection() {
        return $this->rm_thief_acrobat_collection;
    }

    protected $rm_thief_acrobat_lookup;
    public function getThiefAcrobatLookupFunction() {
        return $this->rm_thief_acrobat_lookup;
    }

    public function __construct() {
        $this->rm_thief_acrobat_collection = new RmCollection();
        $this->rm_thief_acrobat_lookup = new ThiefAcrobatFunctionLookup();
    }
}
?>