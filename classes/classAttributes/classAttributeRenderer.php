<?php
require_once __DIR__ . '/../../helper/HtmlHelper.php';

require_once __DIR__ . '/../playerCharacterSkillSet.php';
require_once __DIR__ . '/../characterDetails.php';
require_once __DIR__ . '/../attributeMetadata.php';
require_once __DIR__ . '/../rowClassManager.php';

require_once __DIR__ . '/../rollModifier/rmUIContainer.php';

require_once __DIR__ . '/../../fa/faChevronIcon.php';

require_once 'classAttribute.php';
require_once 'classAttributeBuilder.php';
require_once 'noClassAttributeRenderer.php';

const CLASS_ATTRIBUTE_DIV_ID = 'ca-';

class ClassAttributeRenderer {
    
    protected $class_attribute_builder;
    protected function getClassAttributeBuilder() {
        return $this->class_attribute_builder;
    }

    protected $player_character_skill_set;
    public function getPlayerCharacterSkillSet() {
        return $this->player_character_skill_set;
    }

    protected $character_details;
    public function getCharacterDetails() {
        return $this->character_details;
    }

    protected $attribute_metadata;
    public function getAttributeMetadata() {
        return $this->attribute_metadata;
    }

    protected $row_class_manager;
    public function getRowClassManager() {
        return $this->row_class_manager;
    }

    public function getClassName() {
        return $this->getClassAttributeBuilder()->getAccountClassSummary()->getClassName();
    }

    private $class_attribute_div_id;
    protected function getClassAttributeDivId() {
        return $this->class_attribute_div_id;
    }

    public function __construct(PlayerCharacterSkillSet $player_character_skill_set, CharacterDetails $character_details, AttributeMetadata $attribute_metadata, ClassAttributeBuilder $class_attribute_builder, RowClassManager $row_class_manager) {
        $this->player_character_skill_set = $player_character_skill_set;
        $this->character_details = $character_details;
        $this->attribute_metadata = $attribute_metadata;
        $this->class_attribute_builder = $class_attribute_builder;
        $this->row_class_manager = $row_class_manager;

        $this->class_attribute_div_id = CLASS_ATTRIBUTE_DIV_ID . $this->getClassName();
    }

    public function render() {
        $output_html  = HtmlHelper::buildDivStartTagWithId('', $this->getClassAttributeDivId(), false) . PHP_EOL;
        $output_html .= HtmlHelper::buildSpanTagWithText('csSectionHeader', $this->getClassName()) . PHP_EOL;
        $output_html .= $this->renderClassAttributes() . PHP_EOL;
        $output_html .= HtmlHelper::buildDivEndTag();

        return $output_html;
    }

    private function renderClassAttributes() {
        $output_html = '';
        $this->class_attribute_builder->init();
        if ($this->getClassAttributeBuilder()->isEmpty()) {
            $no_class_renderer = new NoClassAttributeRenderer();
            $output_html .= $no_class_renderer->render($this->getRowClassManager());
        } else {
            $class_attribute_list = $this->class_attribute_builder->getClassAttributeSet()->getAll();
            $class_attribute_count = 0;
            foreach($class_attribute_list AS $class_attribute) {
                $class_attribute_count++;
                $div_style_class_list = $this->buildClassAttributeContainerClasses('caContainer');
                $output_html .= HtmlHelper::buildDivStartTag($div_style_class_list) . PHP_EOL;
                
                $ca_rm_container_id = $this->buildClassAttributeRollModifierContainerId($class_attribute_count);
                $ca_rm_icon_id = $this->buildClassAttributeRollModifierIconId($class_attribute_count);
                $class_attribute_description_text = $this->buildClassAttributeDescription($class_attribute, $ca_rm_container_id, $ca_rm_icon_id);
                $output_html .= HtmlHelper::buildDivTag('caDescription', $class_attribute_description_text) . PHP_EOL;
                if (!empty($class_attribute->getFrequency())) {
                    $output_html .= HtmlHelper::buildDivTag('caValue', $class_attribute->getFrequency()) . PHP_EOL;
                } else if (!empty($class_attribute->getTotal())) {
                    $output_html .= HtmlHelper::buildDivTag('caValue', $class_attribute->getTotal()) . PHP_EOL;
                } else {
                    $output_html .= HtmlHelper::buildDivTag('', '&nbsp;') . PHP_EOL;
                }

                $output_html .= HtmlHelper::buildDivEndTag() . PHP_EOL;

                // Render Javascript for rmCollection type entries
                if (!$class_attribute->isCollectionEmpty()) {          
                    $output_html .= HtmlHelper::buildDivStartTagWithId('', $ca_rm_container_id, true) . PHP_EOL;
                    $rm_ui_container = new RmUIContainer($class_attribute->getRmCollection(), $class_attribute->getDescription());
                    $rm_ui_container->setContainerWidth('100%');
                    $output_html .= $rm_ui_container->render();
                    $output_html .= HtmlHelper::buildDivEndTag() . PHP_EOL;
                }
            }
        }

        return $output_html;
    }

    private function buildClassAttributeContainerClasses($container_class) {
        $row_class_name = $this->getRowClassManager()->getClassName();

        return $container_class . ' ' . $row_class_name;
    }

    private function buildClassAttributeDescription(ClassAttribute $class_attribute, $ca_rm_container_id, $ca_rm_icon_id) {
        if ($class_attribute->isCollectionEmpty()) {
            return $class_attribute->getDescription();
        }

        $rmChevron = new FaChevronIcon();
        $rmChevron->setOnClickJsFunction('rmChevronClick');
        $rmChevron->addOnclickJsParameter($ca_rm_container_id);
        $rmChevron->addOnclickJsParameter($ca_rm_icon_id);
        $rmChevron->addUnquotedOnclickJsParameter('DEFAULT_CLOSED_ICON_CLASS');	// Javascript constant NOT PHP constant
        $rmChevron->addUnquotedOnclickJsParameter('DEFAULT_OPEN_ICON_CLASS');	// Javascript constant NOT PHP constant
        $rmChevron->setIconId($ca_rm_icon_id);

        return $rmChevron->build() . '&nbsp;' . $class_attribute->getDescription();
    }

    private function buildClassAttributeRollModifierContainerId($class_attribute_count) {
        return 'ca-rm-container-' . $class_attribute_count;
    }

    private function buildClassAttributeRollModifierIconId($class_attribute_count) {
        return 'ca-rm-icon-' . $class_attribute_count;
    }
}

?>