<?php
require_once "shablon_class.php";

// Клас, що виводить статті певного розділу (з пагінацією)
class SectionContent extends Modules {

    private $articles;
    private $section_info;
    private $page;

    public function __construct($db) {
        parent::__construct($db);
        $id = isset($this->data["id"]) ? $this->data["id"] : 0;
        $this->section_info = $this->section->get($id);
        if (!$this->section_info) $this->notFound();
        $this->articles = $this->article->getAllOnSectionID($id);
        $this->page = isset($this->data["page"]) ? $this->data["page"] : 1;
        if (!preg_match("/^[1-9][0-9]*$/", (string)$this->page)) $this->notFound();
        $this->count_pages = max(1, ceil(count($this->articles) / $this->config->count_blog));
        if ($this->page > $this->count_pages) $this->notFound();
    }

    protected function getTitle() {
        if ($this->page > 1) return $this->section_info["title"] . " - сторінка " . $this->page;
        return $this->section_info["title"];
    }

    protected function getDescription() {
        return $this->section_info["meta_desc"];
    }

    protected function getKeyWords() {
        return $this->section_info["meta_key"];
    }

    protected function getTop() {
        $sr["title"] = $this->section_info["title"];
        $sr["description"] = $this->section_info["description"];
        return $this->getReplaceTemplate($sr, "section");
    }

    protected function getMiddle() {
        return $this->getBlogArticles($this->articles, $this->page);
    }

    protected function getBottom() {
        return $this->getPagination(count($this->articles), $this->config->count_blog,
            $this->config->address . "?view=section&id=" . $this->data["id"]);
    }
}
?>
