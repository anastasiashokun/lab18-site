<?php
require_once "shablon_class.php";

// Клас, що формує результати пошуку по сайту
class SearchContent extends Modules {

    private $words = array();
    private $results = array();

    public function __construct($db) {
        parent::__construct($db);
        $query = isset($this->data["q"]) ? trim($this->data["q"]) : "";
        // розбиваємо запит на слова, коротші за мінімальну довжину відкидаємо
        foreach (preg_split("/\s+/u", $query, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            if (mb_strlen($word) >= $this->config->min_search) $this->words[] = $word;
        }
        if (count($this->words) > 0) $this->results = $this->article->searchArticles($this->words);
    }

    protected function getTitle() {
        return "Пошук по сайту";
    }

    protected function getDescription() {
        return "Результати пошуку по сайту";
    }

    protected function getKeyWords() {
        return "пошук";
    }

    protected function getMiddle() {
        $text = "<h2>Результати пошуку</h2>";
        if (count($this->words) == 0) {
            return $text . $this->getReplaceTemplate(array("min" => $this->config->min_search), "search_notfound");
        }
        if (count($this->results) == 0) {
            return $text . $this->getReplaceTemplate(array("min" => $this->config->min_search), "search_notfound");
        }
        $sr["count"] = count($this->results);
        $text .= $this->getReplaceTemplate($sr, "search_result");
        foreach ($this->results as $a) {
            $item["title"] = $a["title"];
            $item["intro_text"] = $a["intro_text"];
            $item["link_article"] = $this->config->address . "?view=article&id=" . $a["id"];
            $text .= $this->getReplaceTemplate($item, "search_item");
        }
        return $text;
    }
}
?>
