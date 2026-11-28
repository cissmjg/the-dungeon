<?php

require_once 'rmUIEntry.php';
require_once __DIR__ . '/../../helper/HtmlHelper.php';

class RmUIContainer {

    private $rmCollection;
    public function getRmCollection() {
        return $this->rmCollection;
    }

    private $containerTitle;
    public function getContainerTitle() {
        return $this->containerTitle;
    }

    private $rm_title_style = 'rmModifierContainerTitleStyle';
    public function getTitleStyle() {
        return $this->rm_title_style;
    }

    public function setTitleStyle($title_style) {
        $this->rm_title_style = $title_style;
    }

    private const DEFAULT_CONTAINER_WIDTH = '50%';
    private $container_width = RmUIContainer::DEFAULT_CONTAINER_WIDTH;
    public function getContainerWidth() {
        return $this->container_width; 
    }

    public function setContainerWidth($container_width) {
        $this->container_width = $container_width;
    }

    public function __construct(RmCollection $rm_collection, $container_title) {
        $this->rmCollection = $rm_collection;
        $this->containerTitle = $container_title;
    }

    public function render() {
        $output_html  = '<table style="width: ' . $this->getContainerWidth() . ';">' . PHP_EOL;
        $output_html .= '<tr><td class="' . $this->getTitleStyle() . '" colspan="2">' . $this->getContainerTitle() . '</td></tr>';
        $output_html .= '<tr><th>Description</th><th>Adj</th></tr>' . PHP_EOL;
        
        foreach($this->rmCollection->getAll() AS $rmFactor) {
            $rm_ui_entry = new RmUIEntry($rmFactor);
            $output_html .= $rm_ui_entry->build();
        }

        $output_html .= '</table>' . PHP_EOL;
        return $output_html;
    }
}

?>