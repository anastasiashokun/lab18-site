<?php
require_once "shablon_class.php";

// Клас, що виводить повну статтю при натисненні на "Докладніше"
class ArticleContent extends Modules {

    private $article_info;

    public function __construct($db) {
        parent::__construct($db);
        $id = isset($this->data["id"]) ? $this->data["id"] : 0;
        $this->article_info = $this->article->get($id);
        if (!$this->article_info) $this->notFound();
    }

    protected function getTitle() {
        return $this->article_info["title"];
    }

    protected function getDescription() {
        return $this->article_info["intro_text"];
    }

    protected function getKeyWords() {
        return "php, " . $this->article_info["title"];
    }

    protected function getMiddle() {
        $section = $this->section->get($this->article_info["section_id"]);
        $sr["title"] = $this->article_info["title"];
        $sr["full_text"] = $this->article_info["full_text"];
        $sr["date"] = $this->formatDate($this->article_info["date"]);
        $sr["section_title"] = $section ? $section["title"] : "";
        $sr["link_section"] = $this->config->address . "?view=section&id=" . $this->article_info["section_id"];
        return $this->getReplaceTemplate($sr, "article");
    }
}
?>
